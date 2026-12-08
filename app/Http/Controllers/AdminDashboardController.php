<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Pesanan;
use App\Models\User;
use Illuminate\Http\Request;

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
        } else {
            $tokoId = $user->toko?->id;

            $totalMenu = $tokoId ? Menu::where('toko_id', $tokoId)->count() : 0;
            $totalPendapatan = Pesanan::untukToko($tokoId)->where('status', 'selesai')->sum('total');
            $totalPesanan = Pesanan::untukToko($tokoId)->count();
            $totalPelanggan = Pesanan::untukToko($tokoId)->distinct()->count('user_id');
        }

        return view('admin.dashboard', compact('totalMenu', 'totalPendapatan', 'totalPesanan', 'totalPelanggan'));
    }
}
