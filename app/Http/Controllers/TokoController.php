<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Toko;
use Illuminate\Http\Request;

class TokoController extends Controller
{
    public function index(Request $request)
    {
        // Filter kategori dari ikon di beranda: /toko?kategori={id}
        $kategoriAktif = $request->filled('kategori')
            ? Kategori::find($request->integer('kategori'))
            : null;

        if ($kategoriAktif) {
            $menuKategori = fn ($query) => $query
                ->where('tersedia', true)
                ->where('kategori_id', $kategoriAktif->id);

            $tokos = Toko::whereHas('menus', $menuKategori)
                ->withCount(['menus' => $menuKategori])
                ->latest()
                ->paginate(12)
                ->withQueryString();
        } else {
            $tokos = Toko::withCount('menus')->latest()->paginate(12);
        }

        return view('landing.toko', [
            'tokos'         => $tokos,
            'kategoriAktif' => $kategoriAktif,
        ]);
    }

    public function show(Request $request, Toko $toko)
    {
        $kategoriAktif = $request->filled('kategori')
            ? Kategori::find($request->integer('kategori'))
            : null;

        $toko->load(['menus' => function ($query) use ($kategoriAktif) {
            $query->where('tersedia', true)->with('kategori')->latest();

            if ($kategoriAktif) {
                $query->where('kategori_id', $kategoriAktif->id);
            }
        }]);

        return view('landing.tokoshow', [
            'toko'          => $toko,
            'kategoriAktif' => $kategoriAktif,
        ]);
    }
}
