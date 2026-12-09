<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AdminPelangganController extends Controller
{
    public function index()
    {
        $pelanggans = User::where('role', 'pelanggan')->latest('id')->paginate(10);

        return view('admin.pelanggan', compact('pelanggans'));
    }

    public function status(string $id)
    {
        $pelanggan = User::where('role', 'pelanggan')->findOrFail($id);
        $pelanggan->update(['is_active' => ! $pelanggan->is_active]);

        return back()->with('success', 'Status pelanggan diperbarui.');
    }
}
