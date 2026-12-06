<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Menu;
use App\Models\Toko;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->input('q', ''));

        $kategoriAktif = $request->integer('kategori') ?: null;

        if ($kategoriAktif && ! Kategori::whereKey($kategoriAktif)->exists()) {
            $kategoriAktif = null;
        }

        $menus = Menu::with('kategori')
            ->where('tersedia', true)
            ->when($q !== '', function ($query) use ($q) {
                $query->where('nama', 'like', '%' . $q . '%');
            })
            ->when($kategoriAktif, function ($query, $id) {
                $query->where('kategori_id', $id);
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $kategoris = Kategori::all();
        $tokos = Toko::withCount('menus')->latest()->take(4)->get();

        return view('landing.menu.index', [
            'menus'         => $menus,
            'kategoris'     => $kategoris,
            'q'             => $q,
            'kategoriAktif' => $kategoriAktif,
            'tokos'         => $tokos,
        ]);
    }

    public function show(Menu $menu)
    {
        abort_unless($menu->tersedia, 404, 'Menu tidak tersedia.');

        $menu->load('kategori');

        $menuLain = Menu::where('tersedia', true)
            ->where('kategori_id', $menu->kategori_id)
            ->where('id', '!=', $menu->id)
            ->latest()
            ->take(4)
            ->get();

        return view('landing.menu.show', [
            'menu'     => $menu,
            'menuLain' => $menuLain,
        ]);
    }
}