<?php

namespace App\Http\Controllers;

class PesananController extends Controller
{
    public function index()
    {
        return view('landing.pesanan.index');
    }

    public function show($pesanan)
    {
        return view('landing.pesanan.show');
    }
}