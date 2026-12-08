<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;

class AdminPesananController extends Controller
{
    // Daftar pesanan dan detail wajib memakai scopeUntukPengguna + findOrFail (404 untuk data restoran lain).
    public function index()
    {
        $pesanans = Pesanan::with(['user', 'toko'])->untukPengguna(auth()->user())->latest('id')->paginate(10);

        return view('admin.pesanan', compact('pesanans'));
    }

    public function show(string $id)
    {
        $pesanan = Pesanan::with(['user', 'toko', 'details.menu'])->untukPengguna(auth()->user())->findOrFail($id);

        return view('admin.pesananshow', compact('pesanan'));
    }

    public function bayar(string $id)
    {
        $pesanan = Pesanan::untukPengguna(auth()->user())->findOrFail($id);

        if ($pesanan->status !== 'menunggu') {
            return back()->with('error', 'Status pesanan tidak dapat diubah.');
        }

        $pesanan->tandaiDibayar();

        return back()->with('success', 'Pesanan ditandai dibayar.');
    }

    public function tolak(string $id)
    {
        $pesanan = Pesanan::untukPengguna(auth()->user())->findOrFail($id);

        if ($pesanan->status !== 'menunggu') {
            return back()->with('error', 'Status pesanan tidak dapat diubah.');
        }

        $pesanan->tolak();

        return back()->with('success', 'Pesanan ditolak.');
    }
}
