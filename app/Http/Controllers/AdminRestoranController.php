<?php

namespace App\Http\Controllers;

use App\Models\Toko;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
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
            'gambar'         => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'deskripsi'      => ['nullable', 'string'],
            'name'           => ['required', 'string', 'max:100'],
            'email'          => ['required', 'email', 'max:150', 'unique:users,email'],
            'password'       => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $gambar = null;

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $gambar = $file->hashName();
            $file->move(public_path('tokoimage'), $gambar);
        }

        DB::transaction(function () use ($data, $gambar) {
            $user = User::create([
                'name'     => $data['name'],
                'email'    => $data['email'],
                'password' => Hash::make($data['password']),
                'role'     => 'restoran',
            ]);

            $toko = Toko::create([
                'nama'           => $data['nama'],
                'alamat'         => $data['alamat'],
                'gambar'         => $gambar,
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

    public function edit(string $id)
    {
        $toko = Toko::with('user')->findOrFail($id);

        return view('admin.restoranedit', compact('toko'));
    }

    public function update(Request $request, string $id)
    {
        $data = $request->validate([
            'nama'           => ['required', 'string', 'max:255'],
            'alamat'         => ['required', 'string', 'max:255'],
            'jam_buka'       => ['required', 'string', 'max:255'],
            'jam_tutup'      => ['required', 'string', 'max:255'],
            'rating'         => ['nullable', 'numeric', 'min:0', 'max:5'],
            'estimasi_menit' => ['required', 'integer', 'min:0'],
            'gambar'         => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'deskripsi'      => ['nullable', 'string'],
        ]);

        $toko = Toko::findOrFail($id);
        $toko->fill([
            'nama'           => $data['nama'],
            'alamat'         => $data['alamat'],
            'jam_buka'       => $data['jam_buka'],
            'jam_tutup'      => $data['jam_tutup'],
            'rating'         => $data['rating'] ?? 0,
            'estimasi_menit' => $data['estimasi_menit'],
            'deskripsi'      => $data['deskripsi'] ?? null,
        ]);

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $nama = $file->hashName();
            $file->move(public_path('tokoimage'), $nama);

            if ($toko->gambar && File::exists(public_path('tokoimage/' . $toko->gambar))) {
                File::delete(public_path('tokoimage/' . $toko->gambar));
            }

            $toko->gambar = $nama;
        }

        $toko->save();

        return redirect()->route('admin.restoran.index')->with('success', 'Restoran berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $toko = Toko::findOrFail($id);
        $toko->delete();

        return redirect()->route('admin.restoran.index')->with('success', 'Restoran berhasil dihapus.');
    }

    public function profil()
    {
        $toko = auth()->user()->toko;

        if (! $toko) {
            return redirect()->route('admin.dashboard')->with('error', 'Akun ini belum terhubung dengan restoran.');
        }

        return view('admin.restoranprofil', compact('toko'));
    }

    public function updateProfil(Request $request)
    {
        $toko = auth()->user()->toko;

        if (! $toko) {
            return redirect()->route('admin.dashboard')->with('error', 'Akun ini belum terhubung dengan restoran.');
        }

        $data = $request->validate([
            'nama'           => ['required', 'string', 'max:255'],
            'alamat'         => ['required', 'string', 'max:255'],
            'jam_buka'       => ['required', 'string', 'max:255'],
            'jam_tutup'      => ['required', 'string', 'max:255'],
            'estimasi_menit' => ['required', 'integer', 'min:0'],
            'deskripsi'      => ['nullable', 'string'],
            'foto'           => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        $toko->fill([
            'nama'           => $data['nama'],
            'alamat'         => $data['alamat'],
            'jam_buka'       => $data['jam_buka'],
            'jam_tutup'      => $data['jam_tutup'],
            'estimasi_menit' => $data['estimasi_menit'],
            'deskripsi'      => $data['deskripsi'] ?? null,
        ]);

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $nama = $file->hashName();
            $file->move(public_path('tokoimage'), $nama);

            if ($toko->gambar && File::exists(public_path('tokoimage/' . $toko->gambar))) {
                File::delete(public_path('tokoimage/' . $toko->gambar));
            }

            $toko->gambar = $nama;
        }

        $toko->save();

        return redirect()->route('admin.restoran.profil')->with('success', 'Profil restoran berhasil diperbarui.');
    }
}
