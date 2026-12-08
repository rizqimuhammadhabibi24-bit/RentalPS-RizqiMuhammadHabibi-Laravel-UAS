<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\KonsolController;
use App\Http\Controllers\Admin\PelangganController;
use App\Http\Controllers\Admin\TransaksiController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Halaman pengunjung
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/katalog', [HomeController::class, 'katalog'])->name('katalog');
Route::get('/konsol/{konsol}', [HomeController::class, 'detail'])->name('konsol.detail');

// Keranjang menggunakan session
Route::get('/keranjang', [HomeController::class, 'cart'])->name('cart.index');
Route::post('/keranjang/{konsol}', [HomeController::class, 'addCart'])->name('cart.add');
Route::post('/keranjang/{konsol}/ubah', [HomeController::class, 'updateCart'])->name('cart.update');
Route::post('/keranjang/{konsol}/hapus', [HomeController::class, 'removeCart'])->name('cart.remove');

// Checkout dan riwayat hanya untuk akun pengunjung
Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/checkout', [HomeController::class, 'checkout'])->name('checkout');
    Route::post('/checkout', [HomeController::class, 'storeCheckout'])->name('checkout.store');
    Route::get('/riwayat-sewa', [HomeController::class, 'history'])->name('history');
});

// Profil dapat diperbarui oleh admin maupun pengunjung yang sudah login
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

// Tujuan setelah login, diarahkan berdasarkan role
Route::get('/dashboard', function () {
    if (Auth::user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('home');
})->middleware('auth')->name('dashboard');

// Halaman khusus admin
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin'])
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // CRUD menggunakan Resource Controller sesuai materi Pertemuan 12
        Route::resource('konsol', KonsolController::class);
        Route::resource('pelanggan', PelangganController::class);

        // Daftar dan detail transaksi penyewaan
        Route::get('/transaksi', [TransaksiController::class, 'index'])->name('transaksi.index');
        Route::get('/transaksi/{transaksi}', [TransaksiController::class, 'show'])->name('transaksi.show');
        Route::post('/transaksi/{transaksi}/status', [TransaksiController::class, 'updateStatus'])->name('transaksi.status');
        Route::post('/transaksi/{transaksi}/kembali', [TransaksiController::class, 'returnRental'])->name('transaksi.return');
    });

require __DIR__.'/auth.php';
