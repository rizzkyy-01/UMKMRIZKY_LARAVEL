<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\TokoController;

/*
|--------------------------------------------------------------------------
| Web Routes - Wingman Denim Project
|--------------------------------------------------------------------------
*/

// --- HALAMAN PUBLIK (Bisa Diakses Tanpa Login) ---
Route::get('/', [TokoController::class, 'index'])->name('home');
Route::get('/produk/{id}', [TokoController::class, 'detail'])->name('produk.detail');

// --- FITUR AUTHENTICATION ---
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// --- PROTECTED ROUTES (Wajib Login Terlebih Dahulu) ---
Route::middleware(['auth'])->group(function () {
    
    // ==========================================
    // AREA PELANGGAN / CUSTOMER
    // ==========================================
    Route::get('/keranjang', [TokoController::class, 'keranjang'])->name('keranjang');
    Route::post('/keranjang/tambah/{id}', [TokoController::class, 'tambahKeKeranjang'])->name('keranjang.tambah');
    Route::get('/keranjang/hapus/{id}', [TokoController::class, 'hapusItem'])->name('keranjang.hapus');
    Route::post('/checkout', [TokoController::class, 'checkout'])->name('checkout');

    Route::get('/profile', [TokoController::class, 'profile'])->name('profile');
    Route::post('/profile/update', [TokoController::class, 'update_profile'])->name('profile.update');
    Route::get('/invoice/{id}', [TokoController::class, 'cetakInvoice'])->name('invoice.cetak');
    
    // Fitur Batal Pesanan Pelanggan (Maksimal 1 Hari)
    Route::post('/transaksi/batal/{id}', [TokoController::class, 'batalPesanan'])->name('transaksi.batal');


    // ==========================================
    // AREA ADMIN (Wingman Denim Dashboard)
    // ==========================================
    // Dashboard Utama
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    
    // Manajemen Produk (CRUD)
    Route::get('/admin/produk', [AdminController::class, 'produk'])->name('admin.produk');
    Route::get('/admin/produk/tambah', [AdminController::class, 'tambah_produk'])->name('admin.tambah_produk');
    Route::post('/admin/produk/simpan', [AdminController::class, 'simpan_produk'])->name('admin.simpan_produk');
    Route::get('/admin/produk/edit/{id}', [AdminController::class, 'edit_produk'])->name('admin.edit_produk');
    Route::match(['put', 'post'], '/admin/produk/update/{id}', [AdminController::class, 'update_produk'])->name('admin.update_produk');
    Route::delete('/admin/produk/hapus/{id}', [AdminController::class, 'hapus_produk'])->name('admin.hapus_produk');

    // Manajemen Transaksi & Pelanggan
    Route::get('/admin/transaksi', [AdminController::class, 'transaksi'])->name('admin.transaksi');
    Route::post('/admin/transaksi/update-status/{id}', [AdminController::class, 'update_status_transaksi'])->name('transaksi.updateStatus');
    
    Route::get('/admin/pelanggan', [AdminController::class, 'pelanggan'])->name('admin.pelanggan');
    Route::get('/admin/pelanggan/reset/{id}', [AdminController::class, 'reset_password'])->name('admin.pelanggan.reset');
});