<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// ---------- Halaman publik ----------
Route::get('/', [ProdukController::class, 'home'])->name('home');
Route::get('/tentang', [PageController::class, 'tentang'])->name('tentang');
Route::get('/produk', [ProdukController::class, 'index'])->name('produk.index');
// whereNumber supaya /produk/tambah tidak dianggap sebagai {id}
Route::get('/produk/{id}', [ProdukController::class, 'show'])
    ->whereNumber('id')
    ->name('produk.show');

// ---------- Halaman admin: wajib login DAN role admin ----------
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin', [DashboardController::class, 'index'])->name('admin.dashboard');

    Route::get('/produk/tambah', [ProdukController::class, 'create'])->name('produk.create');
    Route::post('/produk/simpan', [ProdukController::class, 'store'])->name('produk.store');
    Route::get('/produk/{id}/edit', [ProdukController::class, 'edit'])->whereNumber('id')->name('produk.edit');
    Route::put('/produk/{id}', [ProdukController::class, 'update'])->whereNumber('id')->name('produk.update');
    Route::delete('/produk/{id}', [ProdukController::class, 'destroy'])->whereNumber('id')->name('produk.destroy');

    Route::resource('kategori', KategoriController::class)->except('show');
});

// ---------- Bawaan Breeze ----------
// Setelah login, Breeze mengarah ke route 'dashboard':
// admin -> dashboard admin, customer -> beranda
Route::get('/dashboard', function () {
    return auth()->user()->role === 'admin'
        ? redirect()->route('admin.dashboard')
        : redirect()->route('home');
})->middleware('auth')->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';