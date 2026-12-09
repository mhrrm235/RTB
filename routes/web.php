<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\KeranjangController;
use App\Http\Controllers\LaporanCetakController;
use App\Http\Controllers\PesananPelangganController;
use App\Http\Controllers\RekomendasiController;
use Illuminate\Support\Facades\Route;

// Halaman Publik & Pelanggan
Route::get('/', [BerandaController::class, 'index'])->name('beranda');
Route::get('/katalog', [KatalogController::class, 'index'])->name('katalog.index');
Route::get('/produk/{produk}', [KatalogController::class, 'show'])->name('produk.show');
Route::get('/rekomendasi', [RekomendasiController::class, 'index'])->name('rekomendasi.index');

// Keranjang Belanja
Route::get('/keranjang', [KeranjangController::class, 'index'])->name('keranjang.index');
Route::post('/keranjang/tambah/{produk}', [KeranjangController::class, 'tambah'])->name('keranjang.tambah');
Route::patch('/keranjang/ubah/{produk}', [KeranjangController::class, 'ubah'])->name('keranjang.ubah');
Route::delete('/keranjang/hapus/{produk}', [KeranjangController::class, 'hapus'])->name('keranjang.hapus');

// Autentikasi Pelanggan
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.proses');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.proses');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Checkout & Riwayat Pesanan (Memerlukan Login)
Route::middleware('auth')->group(function () {
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'proses'])->name('checkout.proses');

    Route::get('/pesanan', [PesananPelangganController::class, 'index'])->name('pesanan.index');
    Route::get('/pesanan/{transaksi}', [PesananPelangganController::class, 'show'])->name('pesanan.show');
    Route::post('/pesanan/{transaksi}/bukti', [PesananPelangganController::class, 'uploadBukti'])->name('pesanan.upload-bukti');
    Route::post('/pesanan/{transaksi}/batalkan', [PesananPelangganController::class, 'batalkan'])->name('pesanan.batalkan');

    Route::get('/transaksi/{transaksi}/nota', [LaporanCetakController::class, 'nota'])->name('transaksi.nota');
    Route::get('/admin/laporan-penjualan/cetak', [LaporanCetakController::class, 'laporanPenjualan'])->name('admin.laporan.cetak');
});
