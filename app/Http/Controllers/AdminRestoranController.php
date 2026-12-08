<?php

namespace App\Http\Controllers;

use App\Models\Toko;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminRestoranController extends Controller
{
    public function index()
    {
        $tokos = Toko::with('user')->withCount('menus')->paginate(10);

        return view('admin.restoran', compact('tokos'));
    }

    public function create()
    {
        return view('admin.restorancreate');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama'           => ['required', 'string', 'max:255'],
            'alamat'         => ['required', 'string', 'max:255'],
            'jam_buka'       => ['required', 'string', 'max:255'],
            'jam_tutup'      => ['required', 'string', 'max:255'],
            'rating'         => ['nullable', 'numeric', 'min:0', 'max:5'],
            'estimasi_menit' => ['required', 'integer', 'min:0'],
            'gambar'         => ['nullable', 'string', 'max:255'],
            'deskripsi'      => ['nullable', 'string'],
            'name'           => ['required', 'string', 'max:100'],
            'email'          => ['required', 'email', 'max:150', 'unique:users,email'],
            'password'       => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        DB::transaction(function () use ($data) {
            $user = User::create([
                'name'     => $data['name'],
                'email'    => $data['email'],
                'password' => Hash::make($data['password']),
                'role'     => 'restoran',
            ]);

            $toko = Toko::create([
                'nama'           => $data['nama'],
                'alamat'         => $data['alamat'],
                'gambar'         => $data['gambar'] ?? null,
                'jam_buka'       => $data['jam_buka'],
                'jam_tutup'      => $data['jam_tutup'],
                'rating'         => $data['rating'] ?? 0,
                'estimasi_menit' => $data['estimasi_menit'],
                'deskripsi'      => $data['deskripsi'] ?? null,
            ]);

            $toko->user_id = $user->id;
            $toko->save();
        });

        return redirect()->route('admin.restoran.index')->with('success', 'Restoran dan akun pemilik berhasil ditambahkan.');
    }
}
