<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\KategoriController;

// 1. Halaman Depan Apotik (untuk pelanggan)
Route::get('/', function () {
    return view('welcome');
})->name('home');

// 2. ADMIN AREA — semua CRUD produk & kategori
Route::prefix('admin')->name('admin.')->group(function () {

    // CRUD Produk (ini membuat route admin.produk.create, admin.produk.store, dll.)
    Route::resource('produk', ProdukController::class);
    Route::resource('kategori', KategoriController::class);

    // Dashboard admin
    Route::get('/', function () {
        return redirect()->route('admin.produk.index');
    })->name('dashboard');
});


Route::get('/produk', [ProdukController::class, 'index'])->name('produk.index');  