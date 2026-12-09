<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ProfilController extends Controller
{
    public function edit()
    {
        return view('landing.profil', [
            'user' => auth()->user(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name'   => ['required', 'string', 'max:100'],
            'alamat' => ['nullable', 'string', 'max:255'],
            'no_hp'  => ['nullable', 'string', 'max:20'],
        ]);

        auth()->user()->update($data);

        return back()->with('success', 'Profil berhasil diperbarui.');
    }
}
