<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Pesanan;
use App\Models\Toko;
use App\Models\User;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->isAdmin()) {
            $totalMenu = Menu::count();
            $totalPendapatan = Pesanan::where('status', 'selesai')->sum('total');
            $totalPesanan = Pesanan::count();
            $totalPelanggan = User::where('role', 'pelanggan')->count();

            $dashboardUsers = User::where('role', 'pelanggan')->latest('id')->take(5)->get();
            $dashboardTokos = Toko::with('user')->withCount('menus')->latest('id')->take(5)->get();
        } else {
            $tokoId = $user->toko?->id;

            $totalMenu = $tokoId ? Menu::where('toko_id', $tokoId)->count() : 0;
            $totalPendapatan = Pesanan::untukToko($tokoId)->where('status', 'selesai')->sum('total');
            $totalPesanan = Pesanan::untukToko($tokoId)->count();
            $totalPelanggan = Pesanan::untukToko($tokoId)->distinct()->count('user_id');

            // Tabel user & restoran hanya tampil untuk admin.
            $dashboardUsers = collect();
            $dashboardTokos = collect();
        }

        // scopeUntukPengguna sudah membatasi data restoran ke tokonya sendiri.
        $dashboardMenus = Menu::with(['kategori', 'toko'])->untukPengguna($user)->latest('id')->take(5)->get();
        $dashboardPesanans = Pesanan::with(['user', 'toko'])->untukPengguna($user)->latest('id')->take(5)->get();

        return view('admin.dashboard', compact(
            'totalMenu', 'totalPendapatan', 'totalPesanan', 'totalPelanggan',
            'dashboardUsers', 'dashboardTokos', 'dashboardMenus', 'dashboardPesanans'
        ));
    }
}
