<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AuthController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/koleksi', [ProductController::class, 'index'])->name('products.index');
Route::get('/koleksi/{product}', [ProductController::class, 'show'])->name('products.show');

// hanya untuk yang belum login
Route::middleware('guest')->group(function () {
    Route::view('/masuk', 'auth', ['mode' => 'masuk'])->name('login');
    Route::post('/masuk', [AuthController::class, 'login']);
    Route::view('/daftar', 'auth', ['mode' => 'daftar'])->name('register');
    Route::post('/daftar', [AuthController::class, 'register']);
});

Route::post('/keluar', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// sewa: wajib login
Route::middleware('auth')->group(function () {
    Route::post('/sewa/{product}', [\App\Http\Controllers\RentalController::class, 'store'])->name('rentals.store');
    Route::get('/pesanan', [\App\Http\Controllers\RentalController::class, 'index'])->name('rentals.index');
    Route::patch('/pesanan/{rental}/batal', [\App\Http\Controllers\RentalController::class, 'cancel'])->name('rentals.cancel');
    Route::patch('/pesanan/{rental}/ulasan', [\App\Http\Controllers\RentalController::class, 'review'])->name('rentals.review');
    Route::get('/pesanan/{rental}/cetak', [\App\Http\Controllers\RentalController::class, 'cetak'])->name('rentals.cetak');
    Route::get('/profil', [\App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profil', [\App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
});

// admin: wajib login, dicek is_admin di controller
Route::middleware('auth')->prefix('admin')->group(function () {
    Route::get('/', [\App\Http\Controllers\AdminController::class, 'index'])->name('admin');
    Route::post('/produk', [\App\Http\Controllers\AdminController::class, 'store'])->name('admin.products');
    Route::patch('/produk/{product}', [\App\Http\Controllers\AdminController::class, 'update'])->name('admin.products.update');
    Route::patch('/pesanan/{rental}', [\App\Http\Controllers\AdminController::class, 'status'])->name('admin.status');
    Route::delete('/pesanan/{rental}', [\App\Http\Controllers\AdminController::class, 'destroyRental'])->name('admin.rentals.destroy');
    Route::patch('/produk/{product}/tampil', [\App\Http\Controllers\AdminController::class, 'toggle'])->name('admin.products.toggle');
    Route::delete('/produk/{product}', [\App\Http\Controllers\AdminController::class, 'destroy'])->name('admin.products.destroy');
});

// bukti transfer
Route::middleware('auth')->group(function () {
    Route::post('/bukti/{rental}', [\App\Http\Controllers\PaymentController::class, 'upload'])->name('payment.upload');
    Route::get('/bukti/{rental}', [\App\Http\Controllers\PaymentController::class, 'show'])->name('payment.show');
});

// notif pesanan untuk penyewa, dicek berkala oleh halaman
Route::get('/notif', fn () => \App\Models\Rental::where('user_id', auth()->id())->where('notif', true)->get(['id', 'rental_code', 'status']))
    ->middleware('auth')->name('notif');

// rekomendasi busana dari tiga pertanyaan
Route::get('/temukan', function (\Illuminate\Http\Request $request) {
    $hasil = null;

    if ($request->filled('budget')) {
        $hasil = \App\Models\Product::with('category')->where('is_active', true)
            ->when($request->query('daerah') !== 'semua', fn ($q) => $q->whereHas('category', fn ($c) => $c->where('slug', $request->query('daerah'))))
            ->when($request->query('budget') !== 'bebas', fn ($q) => $q->where('daily_price', '<=', (int) $request->query('budget')))
            ->latest()->take(8)->get();
    }

    return view('temukan', [
        'daerah' => \App\Models\Category::where('slug', '!=', 'aksesoris')->orderBy('name')->get(),
        'hasil' => $hasil,
    ]);
})->name('temukan');

Route::view('/cerita', 'cerita')->name('cerita');
Route::get('/kamar-pas', fn () => view('kamar', [
    'produk' => \App\Models\Product::where('is_active', true)->whereNotNull('image')->orderBy('name')->get(),
]))->name('kamar');
