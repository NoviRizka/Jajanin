<?php

namespace App\Http\Controllers;

class MenuController extends Controller
{
    public function index()
    {
        return view('landing.menu.index');
    }

    public function show($menu)
    {
        return view('landing.menu.show');
    }
}