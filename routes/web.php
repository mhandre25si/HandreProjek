<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\KeranjangController;
use App\Http\Controllers\PesananPelangganController;
use Illuminate\Support\Facades\Route;

Route::get('/', [KatalogController::class, 'index'])->name('katalog');

// Autentikasi tanpa Breeze
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'formLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'formRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Keranjang (session, boleh untuk tamu)
Route::get('/keranjang', [KeranjangController::class, 'index'])->name('keranjang.index');
Route::post('/keranjang/{menu}', [KeranjangController::class, 'tambah'])->name('keranjang.tambah');
Route::patch('/keranjang/{menu}', [KeranjangController::class, 'ubah'])->name('keranjang.ubah');
Route::delete('/keranjang/{menu}', [KeranjangController::class, 'hapus'])->name('keranjang.hapus');

// Pesanan (khusus pelanggan)
Route::middleware(['auth', 'role:pelanggan'])->group(function () {
    Route::get('/pesanan', [PesananPelangganController::class, 'index'])->name('pesanan.index');
    Route::post('/pesanan', [PesananPelangganController::class, 'store'])->name('pesanan.store');
    Route::get('/pesanan/{pesanan}', [PesananPelangganController::class, 'show'])->name('pesanan.show');
    Route::post('/pesanan/{pesanan}/bayar', [PesananPelangganController::class, 'bayar'])->name('pesanan.bayar');
    Route::patch('/pesanan/{pesanan}/batal', [PesananPelangganController::class, 'batal'])->name('pesanan.batal');
});
