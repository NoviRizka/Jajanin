<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PesananController extends Controller
{
    public function index()
    {
        $pesanans = Pesanan::where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('landing.pesanan.index', [
            'pesanans' => $pesanans,
        ]);
    }

    public function show(Pesanan $pesanan)
    {
        abort_unless($pesanan->user_id === auth()->id(), 404);

        $pesanan->load('details.menu');

        return view('landing.pesanan.show', [
            'pesanan' => $pesanan,
        ]);
    }

    public function bayar(Request $request, Pesanan $pesanan): RedirectResponse
    {
        abort_unless($pesanan->user_id === auth()->id(), 404);

        if ($pesanan->metode_bayar !== 'transfer' || $pesanan->status !== 'menunggu') {
            return back()->with('error', 'Pembayaran tidak dapat dilakukan untuk pesanan ini.');
        }

        $request->validate([
            'bukti' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        if ($pesanan->bukti_bayar) {
            Storage::disk('public')->delete($pesanan->bukti_bayar);
        }

        $pesanan->bukti_bayar = $request->file('bukti')->store('bukti-bayar', 'public');
        $pesanan->save();

        return redirect()->route('pesanan.show', $pesanan)->with('success', 'Bukti pembayaran terkirim. Menunggu verifikasi admin.');
    }

    public function batal(Pesanan $pesanan): RedirectResponse
    {
        abort_unless($pesanan->user_id === auth()->id(), 404);

        if ($pesanan->status !== 'menunggu') {
            return back()->with('error', 'Pesanan tidak dapat dibatalkan.');
        }

        $pesanan->update(['status' => 'dibatalkan']);

        return redirect()->route('pesanan.show', $pesanan)->with('success', 'Pesanan dibatalkan.');
    }
}
