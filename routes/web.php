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
Route::get('/admin/restoran/create', [AdminRestoranController::class, 'create'])->middleware(['auth', 'admin'])->name('admin.restoran.create');
Route::post('/admin/restoran', [AdminRestoranController::class, 'store'])->middleware(['auth', 'admin'])->name('admin.restoran.store');

Route::get('/admin/kategori', [AdminKategoriController::class, 'index'])->middleware(['auth', 'admin'])->name('admin.kategori.index');
Route::get('/admin/kategori/create', [AdminKategoriController::class, 'create'])->middleware(['auth', 'admin'])->name('admin.kategori.create');
Route::post('/admin/kategori', [AdminKategoriController::class, 'store'])->middleware(['auth', 'admin'])->name('admin.kategori.store');
Route::get('/admin/kategori/{kategori}/edit', [AdminKategoriController::class, 'edit'])->middleware(['auth', 'admin'])->name('admin.kategori.edit');
Route::match(['put', 'patch'], '/admin/kategori/{kategori}', [AdminKategoriController::class, 'update'])->middleware(['auth', 'admin'])->name('admin.kategori.update');
Route::delete('/admin/kategori/{kategori}', [AdminKategoriController::class, 'destroy'])->middleware(['auth', 'admin'])->name('admin.kategori.destroy');

Route::get('/admin/menu', [AdminMenuController::class, 'index'])->middleware(['auth', 'peran:admin,restoran'])->name('admin.menu.index');
Route::get('/admin/menu/create', [AdminMenuController::class, 'create'])->middleware(['auth', 'peran:admin,restoran'])->name('admin.menu.create');
Route::post('/admin/menu', [AdminMenuController::class, 'store'])->middleware(['auth', 'peran:admin,restoran'])->name('admin.menu.store');
Route::get('/admin/menu/{menu}/edit', [AdminMenuController::class, 'edit'])->middleware(['auth', 'peran:admin,restoran'])->name('admin.menu.edit');
Route::match(['put', 'patch'], '/admin/menu/{menu}', [AdminMenuController::class, 'update'])->middleware(['auth', 'peran:admin,restoran'])->name('admin.menu.update');
Route::delete('/admin/menu/{menu}', [AdminMenuController::class, 'destroy'])->middleware(['auth', 'peran:admin,restoran'])->name('admin.menu.destroy');

Route::get('/admin/pesanan', [AdminPesananController::class, 'index'])->middleware(['auth', 'peran:admin,restoran'])->name('admin.pesanan.index');
Route::get('/admin/pesanan/{pesanan}', [AdminPesananController::class, 'show'])->middleware(['auth', 'peran:admin,restoran'])->name('admin.pesanan.show');
Route::patch('/admin/pesanan/{pesanan}/bayar', [AdminPesananController::class, 'bayar'])->middleware(['auth', 'peran:admin,restoran'])->name('admin.pesanan.bayar');
Route::patch('/admin/pesanan/{pesanan}/tolak', [AdminPesananController::class, 'tolak'])->middleware(['auth', 'peran:admin,restoran'])->name('admin.pesanan.tolak');