<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductSize;
use App\Models\Rental;
use App\Models\RentalItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class RentalController extends Controller
{
    public function index()
    {
        $rentals = Rental::with('items.product', 'items.size')
            ->where('user_id', auth()->id())->latest()->get();

        // sudah dibuka penyewa, jadi notifnya dianggap terbaca
        Rental::where('user_id', auth()->id())->where('notif', true)->update(['notif' => false]);

        return view('pesanan', compact('rentals'));
    }

    public function store(Request $request, Product $product)
    {
        abort_unless($product->is_active, 404);

        if (! auth()->user()->phone) {
            return redirect()->route('profile.edit')->withErrors(['phone' => 'Lengkapi nomor HP dan alamat dulu sebelum menyewa.']);
        }

        $data = $request->validate([
            'size_id' => 'required|integer',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        return DB::transaction(function () use ($data, $product) {
            // ukuran harus milik produk ini, dikunci supaya tidak dipesan bersamaan
            $size = ProductSize::where('product_id', $product->id)->lockForUpdate()->findOrFail($data['size_id']);

            // hitung yang sudah disewa pada tanggal yang bertabrakan
            $dipakai = RentalItem::where('product_size_id', $size->id)
                ->whereHas('rental', fn ($q) => $q
                    ->whereNotIn('status', ['cancelled', 'rejected'])
                    ->whereDate('start_date', '<=', $data['end_date'])
                    ->whereDate('end_date', '>=', $data['start_date']))
                ->sum('quantity');

            if ($dipakai >= $size->stock) {
                return back()->withErrors(['size_id' => 'Ukuran ini sudah disewa pada tanggal tersebut.'])->withInput();
            }

            $hari = (int) \Carbon\Carbon::parse($data['start_date'])->diffInDays($data['end_date']) + 1;
            $total = $hari * $product->daily_price;

            $rental = Rental::create([
                'user_id' => auth()->id(),
                'rental_code' => 'AR-' . Str::upper(Str::random(8)),
                'start_date' => $data['start_date'],
                'end_date' => $data['end_date'],
                'total_amount' => $total,
                'status' => 'pending',
            ]);

            $rental->items()->create([
                'product_id' => $product->id,
                'product_size_id' => $size->id,
                'quantity' => 1,
                'daily_price' => $product->daily_price,
                'subtotal' => $total,
            ]);

            return redirect()->route('rentals.index')->with('sukses', 'Pesanan berhasil dibuat.');
        });
    }

    public function cancel(Rental $rental)
    {
        abort_unless($rental->user_id === auth()->id(), 403);

        // yang sudah kirim bukti transfer harus lewat admin, karena uangnya sudah masuk
        if ($rental->status !== 'pending' || $rental->payment_proof) {
            return back()->withErrors(['batal' => 'Pesanan ini tidak bisa dibatalkan sendiri. Hubungi admin.']);
        }

        $rental->update(['status' => 'cancelled']);

        return back()->with('sukses', 'Pesanan dibatalkan.');
    }

    public function review(Request $request, Rental $rental)
    {
        // hanya pemilik pesanan, setelah sewa selesai
        abort_unless($rental->user_id === auth()->id() && $rental->status === 'done', 403);
        $data = $request->validate([
            'rating' => 'required|integer|between:1,5',
            'review' => 'nullable|string|max:255',
        ]);

        $rental->forceFill($data)->save();

        return back()->with('sukses', 'Terima kasih atas ulasannya.');
    }

    public function cetak(Rental $rental)
    {
        abort_unless(auth()->user()->is_admin || $rental->user_id === auth()->id(), 403);
        abort_unless(in_array($rental->status, ['approved', 'done']), 404);
        $rental->load('user', 'items.product', 'items.size');

        return view('cetak', compact('rental'));
    }
}
