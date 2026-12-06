<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Menu;
use App\Models\Toko;

class LandingController extends Controller
{
    public function index()
    {
        $kategoris = Kategori::all();
        $menus = Menu::with('kategori')->where('tersedia', true)->latest()->take(8)->get();
        $tokos = Toko::withCount('menus')->latest()->take(4)->get();

        return view('landing.index', [
            'kategoris' => $kategoris,
            'menus'     => $menus,
            'tokos'     => $tokos,
        ]);
    }

    public function about()
    {
        return view('landing.about');
    }

    public function contact()
    {
        return view('landing.contact');
    }

    public function faqs()
    {
        return view('landing.faqs');
    }
}