<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminPesananController extends Controller
{
    // Daftar pesanan dan detail wajib memakai scopeUntukPengguna + findOrFail (404 untuk data restoran lain).
    public function index()
    {
        return response('', 200);
    }
}
