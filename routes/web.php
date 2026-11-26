<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\LandingController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\KeranjangController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\ProfilController;

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminKategoriController;
use App\Http\Controllers\AdminMenuController;
use App\Http\Controllers\AdminPesananController;
use App\Http\Controllers\AdminPelangganController;


/* ===== LANDING ===== */
Route::get('/', [LandingController::class, 'index'])->name('home');
Route::get('/about', [LandingController::class, 'about'])->name('about');
Route::get('/contact', [LandingController::class, 'contact'])->name('contact');
Route::get('/faqs', [LandingController::class, 'faqs'])->name('faqs');

Route::get('/menu', [MenuController::class, 'index'])->name('menu.index');
Route::get('/menu/{menu}', [MenuController::class, 'show'])->name('menu.show');

Route::get('/keranjang', [KeranjangController::class, 'index'])->name('keranjang.index');
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');

Route::get('/pesanan', [PesananController::class, 'index'])->name('pesanan.index');
Route::get('/pesanan/{pesanan}', [PesananController::class, 'show'])->name('pesanan.show');

Route::get('/profil', [ProfilController::class, 'edit'])->name('profil.edit');


/* ===== AUTH ===== */
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');


/* ===== ADMIN ===== */
Route::get('/admin', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
Route::get('/admin/pelanggan', [AdminPelangganController::class, 'index'])->name('admin.pelanggan.index');

Route::get('/admin/kategori', [AdminKategoriController::class, 'index'])->name('admin.kategori.index');
Route::get('/admin/kategori/create', [AdminKategoriController::class, 'create'])->name('admin.kategori.create');

Route::get('/admin/menu', [AdminMenuController::class, 'index'])->name('admin.menu.index');
Route::get('/admin/menu/create', [AdminMenuController::class, 'create'])->name('admin.menu.create');

Route::get('/admin/pesanan', [AdminPesananController::class, 'index'])->name('admin.pesanan.index');
Route::get('/admin/pesanan/{pesanan}', [AdminPesananController::class, 'show'])->name('admin.pesanan.show');