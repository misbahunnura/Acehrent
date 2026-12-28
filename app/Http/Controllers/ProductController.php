<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\RentalItem;
use Carbon\Carbon;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')
            ->where('is_active', true)
            ->when(request('category'), fn ($query, $category) =>
                $query->whereHas('category', fn ($q) => $q->where('slug', $category))
            )
            ->when(request('q'), fn ($query, $term) =>
                $query->where('name', 'like', "%{$term}%")
            )
            ->when(request('ukuran'), fn ($query, $ukuran) =>
                $query->whereHas('sizes', fn ($q) => $q->where('size_label', $ukuran)->where('stock', '>', 0))
            )
            ->when(request('urut') === 'murah', fn ($query) => $query->orderBy('daily_price'))
            ->when(request('urut') === 'mahal', fn ($query) => $query->orderByDesc('daily_price'))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();
        $sizes = \App\Models\ProductSize::distinct()->orderBy('size_label')->pluck('size_label');

        return view('products.index', compact('products', 'categories', 'sizes'));
    }

    public function show(Product $product)
    {
        abort_unless($product->is_active, 404);
        
        // tanggal yang stoknya sudah habis, dikelompokkan per ukuran
        $penuh = [];
        foreach ($product->sizes as $size) {
            $items = RentalItem::with('rental')
                ->where('product_size_id', $size->id)
                ->whereHas('rental', fn ($q) => $q
                    ->whereNotIn('status', ['cancelled', 'rejected'])
                    ->whereDate('end_date', '>=', today()))
                ->get();

            $terpakai = [];
            foreach ($items as $item) {
                $hari = Carbon::parse($item->rental->start_date)->max(today());
                for (; $hari->lte($item->rental->end_date); $hari->addDay()) {
                    $tgl = $hari->toDateString();
                    $terpakai[$tgl] = ($terpakai[$tgl] ?? 0) + $item->quantity;
                }
            }

            $habis = array_keys(array_filter($terpakai, fn ($n) => $n >= $size->stock));
            sort($habis);
            $penuh[$size->id] = $habis;
        }

        return view('products.show', compact('product', 'penuh'));
    }
}
