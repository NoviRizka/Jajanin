<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Menu;

class LandingController extends Controller
{
    public function index()
    {
        $kategoris = Kategori::all();
        $menus = Menu::with('kategori')->where('tersedia', true)->latest()->take(8)->get();

        return view('landing.index', [
            'kategoris' => $kategoris,
            'menus'     => $menus,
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