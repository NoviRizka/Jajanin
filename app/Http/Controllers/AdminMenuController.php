<?php

namespace App\Http\Controllers;

use App\Models\DetailPesanan;
use App\Models\Kategori;
use App\Models\Menu;
use App\Models\Toko;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class AdminMenuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    // Daftar menu wajib memakai scopeUntukPengguna + findOrFail (404 untuk data restoran lain).
    public function index()
    {
        $menus = Menu::with(['kategori', 'toko'])->untukPengguna(auth()->user())->latest('id')->paginate(10);

        return view('admin.menu', compact('menus'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kategoris = Kategori::orderBy('nama')->get();
        $tokos = auth()->user()->isAdmin() ? Toko::orderBy('nama')->get() : collect();

        return view('admin.menucreate', compact('kategoris', 'tokos'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $rules = [
            'kategori_id' => ['required', 'integer', 'exists:kategoris,id'],
            'nama'        => ['required', 'string', 'max:255'],
            'deskripsi'   => ['nullable', 'string'],
            'harga'       => ['required', 'integer', 'min:0'],
            'gambar'      => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];

        if (auth()->user()->isAdmin()) {
            $rules['toko_id'] = ['required', 'integer', 'exists:tokos,id'];
        }

        $data = $request->validate($rules);

        if (auth()->user()->isAdmin()) {
            $tokoId = $data['toko_id'];
        } else {
            $tokoId = auth()->user()->toko?->id;

            if (! $tokoId) {
                return back()->with('error', 'Akun restoran belum memiliki toko.');
            }
        }

        $gambar = null;

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $gambar = $file->hashName();
            $file->move(public_path('menuimage'), $gambar);
        }

        Menu::create([
            'kategori_id' => $data['kategori_id'],
            'toko_id'     => $tokoId,
            'nama'        => $data['nama'],
            'deskripsi'   => $data['deskripsi'] ?? null,
            'harga'       => $data['harga'],
            'gambar'      => $gambar,
            'tersedia'    => $request->boolean('tersedia'),
        ]);

        return redirect()->route('admin.menu.index')->with('success', 'Menu berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $menu = Menu::untukPengguna(auth()->user())->findOrFail($id);
        $kategoris = Kategori::orderBy('nama')->get();
        $tokos = auth()->user()->isAdmin() ? Toko::orderBy('nama')->get() : collect();

        return view('admin.menuedit', compact('menu', 'kategoris', 'tokos'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $menu = Menu::untukPengguna(auth()->user())->findOrFail($id);

        $rules = [
            'kategori_id' => ['required', 'integer', 'exists:kategoris,id'],
            'nama'        => ['required', 'string', 'max:255'],
            'deskripsi'   => ['nullable', 'string'],
            'harga'       => ['required', 'integer', 'min:0'],
            'gambar'      => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];

        if (auth()->user()->isAdmin()) {
            $rules['toko_id'] = ['required', 'integer', 'exists:tokos,id'];
        }

        $data = $request->validate($rules);

        if (auth()->user()->isAdmin()) {
            $tokoId = $data['toko_id'];
        } else {
            $tokoId = auth()->user()->toko?->id;

            if (! $tokoId) {
                return back()->with('error', 'Akun restoran belum memiliki toko.');
            }
        }

        $gambar = $menu->gambar;

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $gambar = $file->hashName();
            $file->move(public_path('menuimage'), $gambar);

            if ($menu->gambar && File::exists(public_path('menuimage/' . $menu->gambar))) {
                File::delete(public_path('menuimage/' . $menu->gambar));
            }
        }

        $menu->update([
            'kategori_id' => $data['kategori_id'],
            'toko_id'     => $tokoId,
            'nama'        => $data['nama'],
            'deskripsi'   => $data['deskripsi'] ?? null,
            'harga'       => $data['harga'],
            'gambar'      => $gambar,
            'tersedia'    => $request->boolean('tersedia'),
        ]);

        return redirect()->route('admin.menu.index')->with('success', 'Menu berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $menu = Menu::untukPengguna(auth()->user())->findOrFail($id);

        if (DetailPesanan::where('menu_id', $menu->id)->exists()) {
            return back()->with('error', 'Menu tidak dapat dihapus karena sudah tercatat pada pesanan.');
        }

        $gambar = $menu->gambar;

        $menu->delete();

        if ($gambar && File::exists(public_path('menuimage/' . $gambar))) {
            File::delete(public_path('menuimage/' . $gambar));
        }

        return redirect()->route('admin.menu.index')->with('success', 'Menu berhasil dihapus.');
    }
}
