<?php

namespace App\Http\Controllers;

use App\Models\Toko;

class TokoController extends Controller
{
    public function index()
    {
        $tokos = Toko::withCount('menus')->latest()->paginate(12);

        return view('landing.toko.index', [
            'tokos' => $tokos,
        ]);
    }

    public function show(Toko $toko)
    {
        $toko->load(['menus' => function ($query) {
            $query->where('tersedia', true)->with('kategori')->latest();
        }]);

        return view('landing.toko.show', [
            'toko' => $toko,
        ]);
    }
}
