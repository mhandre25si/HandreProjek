<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\KeranjangController;
use App\Http\Controllers\PesananPelangganController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\PesananController as AdminPesananController;
use App\Http\Controllers\Admin\PembelianController;
use App\Http\Controllers\Admin\PemasokController;
use App\Http\Controllers\Admin\PengeluaranController;
use App\Http\Controllers\Admin\StokController;
use App\Http\Controllers\Admin\LaporanController;

Route::get('/', [KatalogController::class, 'index'])->name('katalog');


Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'formLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'formRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
    Route::get('/keranjang', [KeranjangController::class, 'index'])->name('keranjang.index');
    Route::post('/keranjang/{menu}', [KeranjangController::class, 'tambah'])->name('keranjang.tambah');
    Route::patch('/keranjang/{menu}', [KeranjangController::class, 'ubah'])->name('keranjang.ubah');
    Route::delete('/keranjang/{menu}', [KeranjangController::class, 'hapus'])->name('keranjang.hapus');


Route::middleware(['auth', 'role:pelanggan'])->group(function () {
    Route::get('/pesanan', [PesananPelangganController::class, 'index'])->name('pesanan.index');
    Route::post('/pesanan', [PesananPelangganController::class, 'store'])->name('pesanan.store');
    Route::get('/pesanan/{pesanan}', [PesananPelangganController::class, 'show'])->name('pesanan.show');
    Route::post('/pesanan/{pesanan}/bayar', [PesananPelangganController::class, 'bayar'])->name('pesanan.bayar');
    Route::patch('/pesanan/{pesanan}/batal', [PesananPelangganController::class, 'batal'])->name('pesanan.batal');
});

Route::middleware(['auth', 'role:admin,staf'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/pesanan', [AdminPesananController::class, 'index'])->name('pesanan.index');
    Route::get('/pesanan/{pesanan}', [AdminPesananController::class, 'show'])->name('pesanan.show');
    Route::patch('/pesanan/{pesanan}/status', [AdminPesananController::class, 'status'])->name('pesanan.status');
    Route::get('/stok', [StokController::class, 'index'])->name('stok.index');
    Route::post('/stok/gerak', [StokController::class, 'gerak'])->name('stok.gerak');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::patch('/pesanan/{pesanan}/verifikasi', [AdminPesananController::class, 'verifikasi'])->name('pesanan.verifikasi');
    Route::resource('menu', MenuController::class)->except('show');
    Route::post('/stok', [StokController::class, 'store'])->name('stok.store');
    Route::delete('/stok/{bahan}', [StokController::class, 'destroy'])->name('stok.destroy');
    Route::resource('pemasok', PemasokController::class)->only(['index', 'store', 'destroy']);
    Route::resource('pembelian', PembelianController::class)->only(['index', 'store']);
    Route::resource('pengeluaran', PengeluaranController::class)->only(['index', 'store', 'destroy']);
        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/pdf', [LaporanController::class, 'pdf'])->name('laporan.pdf');
    Route::get('/laporan/csv', [LaporanController::class, 'csv'])->name('laporan.csv');
});