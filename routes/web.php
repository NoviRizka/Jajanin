<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\LandingController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\TokoController;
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

Route::get('/toko', [TokoController::class, 'index'])->name('toko.index');
Route::get('/toko/{toko}', [TokoController::class, 'show'])->name('toko.show');

Route::get('/keranjang', [KeranjangController::class, 'index'])->middleware('auth')->name('keranjang.index');
Route::get('/checkout', [CheckoutController::class, 'index'])->middleware('auth')->name('checkout.index');
Route::post('/keranjang', [KeranjangController::class, 'store'])->middleware('auth')->name('keranjang.store');
Route::patch('/keranjang/{menu}', [KeranjangController::class, 'update'])->middleware('auth')->name('keranjang.update');
Route::delete('/keranjang/{menu}', [KeranjangController::class, 'destroy'])->middleware('auth')->name('keranjang.destroy');
Route::delete('/keranjang', [KeranjangController::class, 'clear'])->middleware('auth')->name('keranjang.clear');
Route::post('/checkout', [CheckoutController::class, 'store'])->middleware('auth')->name('checkout.store');

Route::get('/pesanan', [PesananController::class, 'index'])->middleware('auth')->name('pesanan.index');
Route::get('/pesanan/{pesanan}', [PesananController::class, 'show'])->middleware('auth')->name('pesanan.show');
Route::post('/pesanan/{pesanan}/bayar', [PesananController::class, 'bayar'])->middleware('auth')->name('pesanan.bayar');
Route::post('/pesanan/{pesanan}/batal', [PesananController::class, 'batal'])->middleware('auth')->name('pesanan.batal');

Route::get('/profil', [ProfilController::class, 'edit'])->middleware('auth')->name('profil.edit');


/* ===== AUTH ===== */
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.store');
Route::post('/register', [AuthController::class, 'register'])->name('register.store');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');


/* ===== ADMIN ===== */
Route::get('/admin', [AdminDashboardController::class, 'index'])->middleware(['auth', 'admin'])->name('admin.dashboard');
Route::get('/admin/pelanggan', [AdminPelangganController::class, 'index'])->middleware(['auth', 'admin'])->name('admin.pelanggan.index');

Route::get('/admin/kategori', [AdminKategoriController::class, 'index'])->middleware(['auth', 'admin'])->name('admin.kategori.index');
Route::get('/admin/kategori/create', [AdminKategoriController::class, 'create'])->middleware(['auth', 'admin'])->name('admin.kategori.create');

Route::get('/admin/menu', [AdminMenuController::class, 'index'])->middleware(['auth', 'admin'])->name('admin.menu.index');
Route::get('/admin/menu/create', [AdminMenuController::class, 'create'])->middleware(['auth', 'admin'])->name('admin.menu.create');

Route::get('/admin/pesanan', [AdminPesananController::class, 'index'])->middleware(['auth', 'admin'])->name('admin.pesanan.index');
Route::get('/admin/pesanan/{pesanan}', [AdminPesananController::class, 'show'])->middleware(['auth', 'admin'])->name('admin.pesanan.show');