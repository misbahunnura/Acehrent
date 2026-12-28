<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Rental;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    private function cekAdmin(): void
    {
        abort_unless(auth()->user()?->is_admin, 403);
    }

    public function index()
    {
        $this->cekAdmin();

        return view('admin', [
            'rentals' => Rental::with('user', 'items.product', 'items.size')->latest()->get(),
            'categories' => Category::orderBy('name')->get(),
            'products' => Product::orderBy('name')->get(),
        ]);
    }

    public function status(Request $request, Rental $rental)
    {
        $this->cekAdmin();
        $data = $request->validate([
            'status' => 'required|in:approved,rejected,done',
            'returned_at' => 'nullable|required_if:status,done|date|before_or_equal:today',
            'reject_reason' => 'nullable|required_if:status,rejected|string|max:255',
        ], ['reject_reason.required_if' => 'Tulis alasan penolakan dulu.']);

        // pesanan menunggu bisa disetujui/ditolak, yang disetujui bisa diselesaikan
        $asal = $data['status'] === 'done' ? 'approved' : 'pending';
        if ($rental->status !== $asal) {
            return back()->withErrors(['status' => 'Status pesanan ini tidak bisa diubah lagi.']);
        }

        $ubah = ['status' => $data['status'], 'notif' => true];

        if ($data['status'] === 'rejected') {
            $ubah['reject_reason'] = $data['reject_reason'];
        }

        if ($data['status'] === 'done') {
            $kembali = Carbon::parse($data['returned_at'])->startOfDay();
            $telat = $kembali->gt($rental->end_date) ? (int) abs($rental->end_date->diffInDays($kembali)) : 0;
            // denda per hari telat = harga sewa per hari
            $perHari = $rental->items->sum(fn ($i) => $i->daily_price * $i->quantity);
            $ubah['returned_at'] = $kembali->toDateString();
            $ubah['late_fee'] = $telat * $perHari;
        }

        $rental->forceFill($ubah)->save();

        return back()->with('sukses', 'Status diperbarui.');
    }

    public function destroyRental(Rental $rental)
    {
        $this->cekAdmin();

        // pesanan yang masih berjalan tidak boleh dihapus
        if (in_array($rental->status, ['pending', 'approved'])) {
            return back()->withErrors(['status' => 'Pesanan yang masih berjalan tidak bisa dihapus.']);
        }

        if ($rental->payment_proof) {
            Storage::disk('local')->delete($rental->payment_proof);
        }
        $rental->delete();

        return back()->with('sukses', 'Pesanan dihapus.');
    }

    public function toggle(Product $product)
    {
        $this->cekAdmin();
        $product->update(['is_active' => ! $product->is_active]);

        return back()->with('sukses', $product->is_active ? 'Produk ditampilkan lagi.' : 'Produk disembunyikan.');
    }

    public function destroy(Product $product)
    {
        $this->cekAdmin();

        // produk yang pernah disewa tidak dihapus supaya riwayat pesanan tetap utuh
        if ($product->rentalItems()->exists()) {
            $product->update(['is_active' => false]);

            return back()->with('sukses', 'Produk ini punya riwayat sewa, jadi hanya disembunyikan.');
        }

        Storage::disk('public')->delete(array_filter([$product->image, $product->video]));
        $product->delete();

        return back()->with('sukses', 'Produk dihapus.');
    }

    public function update(Request $request, Product $product)
    {
        $this->cekAdmin();
        $data = $request->validate([
            'name' => 'required|max:150',
            'daily_price' => 'required|numeric|min:0',
            'image' => 'nullable|image|max:2048',
            'video' => 'nullable|file|mimetypes:video/mp4|max:20480',
            'description' => 'nullable|string|max:2000',
            'stok' => 'required|array',
            'stok.*' => 'nullable|integer|min:0',
        ]);

        // centang "Hapus" = file dibuang dan kolomnya dikosongkan
        foreach (['hapus_foto' => 'image', 'hapus_video' => 'video'] as $centang => $kolom) {
            if ($request->boolean($centang) && $product->$kolom) {
                Storage::disk('public')->delete($product->$kolom);
                $product->$kolom = null;
            }
        }

        // foto lama hanya diganti kalau ada foto baru
        unset($data['image']);
        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        unset($data['video']);
        if ($request->hasFile('video')) {
            if ($product->video) {
                Storage::disk('public')->delete($product->video);
            }
            $data['video'] = $request->file('video')->store('videos', 'public');
        }

        DB::transaction(function () use ($product, $data) {
            foreach ($data['stok'] as $ukuran => $jumlah) {
                $size = $product->sizes()->where('size_label', $ukuran)->first();
                if ($size) {
                    $size->update(['stock' => (int) $jumlah]);
                } elseif ($jumlah > 0) {
                    $product->sizes()->create(['size_label' => $ukuran, 'stock' => (int) $jumlah]);
                }
            }

            unset($data['stok']);
            $data['stock'] = $product->sizes()->sum('stock');
            $product->forceFill($data)->save();
        });

        return back()->with('sukses', 'Produk diperbarui.');
    }

    public function store(Request $request)
    {
        $this->cekAdmin();
        $data = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|max:150',
            'daily_price' => 'required|numeric|min:0',
            'image' => 'nullable|image|max:2048',
            'stok' => 'required|array',
            'stok.*' => 'nullable|integer|min:0',
        ]);

        $stok = array_filter($data['stok']); // buang ukuran yang kosong atau 0
        if (! $stok) {
            return back()->withErrors(['stok' => 'Isi stok minimal satu ukuran.'])->withInput();
        }

        DB::transaction(function () use ($request, $data, $stok) {
            $product = Product::create([
                'category_id' => $data['category_id'],
                'name' => $data['name'],
                'slug' => Str::slug($data['name']) . '-' . Str::lower(Str::random(4)),
                'daily_price' => $data['daily_price'],
                'stock' => array_sum($stok),
                'image' => $request->file('image')?->store('products', 'public'),
            ]);

            foreach ($stok as $ukuran => $jumlah) {
                $product->sizes()->create(['size_label' => $ukuran, 'stock' => $jumlah]);
            }
        });

        return back()->with('sukses', 'Produk ditambahkan.');
    }
}
