<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminPelangganController extends Controller
{
    public function index()
    {
        $pelanggans = User::where('role', 'pelanggan')->latest('id')->paginate(10);

        return view('admin.pelanggan', compact('pelanggans'));
    }

    public function create()
    {
        return view('admin.pelanggancreate');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:100'],
            'email'    => ['required', 'email', 'max:150', 'unique:users,email'],
            'no_hp'    => ['nullable', 'string', 'max:20'],
            'alamat'   => ['nullable', 'string', 'max:255'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        User::create([
            'name'      => $data['name'],
            'email'     => $data['email'],
            'no_hp'     => $data['no_hp'] ?? null,
            'alamat'    => $data['alamat'] ?? null,
            'password'  => Hash::make($data['password']),
            'role'      => 'pelanggan', // selalu pelanggan, tidak boleh dari input
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.pelanggan.index')->with('success', 'Pelanggan berhasil ditambahkan.');
    }

    public function status(string $id)
    {
        $pelanggan = User::where('role', 'pelanggan')->findOrFail($id);
        $pelanggan->update(['is_active' => ! $pelanggan->is_active]);

        return back()->with('success', 'Status pelanggan diperbarui.');
    }

    public function edit(string $id)
    {
        $pelanggan = User::where('role', 'pelanggan')->findOrFail($id);

        return view('admin.pelangganedit', compact('pelanggan'));
    }

    public function update(Request $request, string $id)
    {
        $pelanggan = User::where('role', 'pelanggan')->findOrFail($id);

        $data = $request->validate([
            'name'     => ['required', 'string', 'max:100'],
            'email'    => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($pelanggan->id)],
            'no_hp'    => ['nullable', 'string', 'max:20'],
            'alamat'   => ['nullable', 'string', 'max:255'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        $pelanggan->name   = $data['name'];
        $pelanggan->email  = $data['email'];
        $pelanggan->no_hp  = $data['no_hp'] ?? null;
        $pelanggan->alamat = $data['alamat'] ?? null;

        if (! empty($data['password'])) {
            $pelanggan->password = Hash::make($data['password']);
        }

        $pelanggan->save();

        return redirect()->route('admin.pelanggan.index')->with('success', 'Pelanggan berhasil diperbarui.');
    }
}
