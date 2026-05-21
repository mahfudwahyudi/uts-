<?php

use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\ProdukController;
use App\Http\Controllers\Admin\TransaksiController;
use App\Models\Kategori;
use App\Models\Produk;
use App\Models\Transaksi;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', function () {
        return view('admin.dashboard', [
            'kategoriCount' => Kategori::count(),
            'produkCount' => Produk::count(),
            'transaksiCount' => Transaksi::count(),
        ]);
    })->name('dashboard');

    Route::get('/kategori', [KategoriController::class, 'index'])->name('kategori.index');
    Route::get('/produk', [ProdukController::class, 'index'])->name('produk.index');
    Route::get('/transaksi', [TransaksiController::class, 'index'])->name('transaksi.index');
});
