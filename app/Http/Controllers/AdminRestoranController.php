<?php

namespace App\Http\Controllers;

use App\Models\Toko;
use Illuminate\Http\Request;

class AdminRestoranController extends Controller
{
    public function index()
    {
        $tokos = Toko::with('user')->withCount('menus')->paginate(10);

        return view('admin.restoran', compact('tokos'));
    }
}
