<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\LandingController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TokoController;
use App\Http\Controllers\KeranjangController;

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminKategoriController;
use App\Http\Controllers\AdminMenuController;
use App\Http\Controllers\AdminPesananController;
use App\Http\Controllers\AdminPelangganController;
use App\Http\Controllers\AdminRestoranController;


/* ===== LANDING ===== */
Route::get('/', [LandingController::class, 'index'])->name('home');

Route::get('/toko', [TokoController::class, 'index'])->name('toko.index');
Route::get('/toko/{toko}', [TokoController::class, 'show'])->name('toko.show');

Route::get('/keranjang', [KeranjangController::class, 'index'])->middleware('auth')->name('keranjang.index');
Route::post('/keranjang', [KeranjangController::class, 'store'])->middleware('auth')->name('keranjang.store');
Route::patch('/keranjang/{menu}', [KeranjangController::class, 'update'])->middleware('auth')->name('keranjang.update');
Route::delete('/keranjang/{menu}', [KeranjangController::class, 'destroy'])->middleware('auth')->name('keranjang.destroy');
Route::delete('/keranjang', [KeranjangController::class, 'clear'])->middleware('auth')->name('keranjang.clear');


/* ===== AUTH ===== */
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.store');
Route::post('/register', [AuthController::class, 'register'])->name('register.store');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');


/* ===== ADMIN ===== */
Route::get('/admin', [AdminDashboardController::class, 'index'])->middleware(['auth', 'peran:admin,restoran'])->name('admin.dashboard');
Route::get('/admin/pelanggan', [AdminPelangganController::class, 'index'])->middleware(['auth', 'admin'])->name('admin.pelanggan.index');
Route::get('/admin/restoran', [AdminRestoranController::class, 'index'])->middleware(['auth', 'admin'])->name('admin.restoran.index');

Route::get('/admin/kategori', [AdminKategoriController::class, 'index'])->middleware(['auth', 'admin'])->name('admin.kategori.index');
Route::get('/admin/kategori/create', [AdminKategoriController::class, 'create'])->middleware(['auth', 'admin'])->name('admin.kategori.create');

Route::get('/admin/menu', [AdminMenuController::class, 'index'])->middleware(['auth', 'peran:admin,restoran'])->name('admin.menu.index');
Route::get('/admin/menu/create', [AdminMenuController::class, 'create'])->middleware(['auth', 'peran:admin,restoran'])->name('admin.menu.create');

Route::get('/admin/pesanan', [AdminPesananController::class, 'index'])->middleware(['auth', 'peran:admin,restoran'])->name('admin.pesanan.index');
Route::get('/admin/pesanan/{pesanan}', [AdminPesananController::class, 'show'])->middleware(['auth', 'peran:admin,restoran'])->name('admin.pesanan.show');