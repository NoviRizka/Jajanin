<?php

namespace App\Http\Controllers;

use App\Models\DetailPesanan;
use App\Models\Pesanan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PesananController extends Controller
{
    public function create()
    {
        $summary = KeranjangController::summary();

        if (empty($summary['items'])) {
            return redirect()->route('keranjang.index')->with('error', 'Keranjang masih kosong.');
        }

        return view('landing.checkout', [
            'cartItems' => $summary['items'],
            'subtotal'  => $summary['subtotal'],
            'discount'  => KeranjangController::DISCOUNT,
            'shipping'  => KeranjangController::SHIPPING,
            'tax'       => $summary['tax'],
            'total'     => $summary['total'],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'alamat_kirim' => ['required', 'string', 'max:255'],
            'no_hp'        => ['required', 'string', 'max:20'],
            'catatan'      => ['nullable', 'string', 'max:500'],
            'metode_bayar' => ['required', 'in:cod,transfer'],
        ]);

        $summary = KeranjangController::summary();
        $items = $summary['items'];

        if (empty($items)) {
            return redirect()->route('keranjang.index')->with('error', 'Keranjang masih kosong.');
        }

        $tokoIds = collect($items)->map(fn ($item) => $item['menu']->toko_id)->unique();

        if ($tokoIds->count() !== 1 || $tokoIds->first() === null) {
            return back()->with('error', 'Keranjang harus berisi menu dari satu toko.');
        }

        $tokoId = (int) $tokoIds->first();

        $pesanan = DB::transaction(function () use ($data, $summary, $items, $tokoId) {
            do {
                $kode = 'PJ-' . now()->format('YmdHis') . '-' . strtoupper(Str::random(4));
            } while (Pesanan::where('kode_pesanan', $kode)->exists());

            $pesanan = Pesanan::create([
                'user_id'      => auth()->id(),
                'toko_id'      => $tokoId,
                'kode_pesanan' => $kode,
                'total'        => $summary['total'],
                'alamat_kirim' => $data['alamat_kirim'],
                'no_hp'        => $data['no_hp'],
                'catatan'      => $data['catatan'] ?? null,
                'metode_bayar' => $data['metode_bayar'],
                'status'       => 'menunggu',
            ]);

            foreach ($items as $item) {
                DetailPesanan::create([
                    'pesanan_id' => $pesanan->id,
                    'menu_id'    => $item['menu']->id,
                    'jumlah'     => $item['qty'],
                    'harga'      => $item['harga'],
                    'subtotal'   => $item['subtotal'],
                ]);
            }

            return $pesanan;
        });

        session()->forget('cart');

        return redirect()->route('pesanan.show', $pesanan->id)->with('success', 'Pesanan berhasil dibuat.');
    }

    public function index()
    {
        $pesanans = Pesanan::with('toko')
            ->where('user_id', auth()->id())
            ->latest('id')
            ->paginate(10);

        return view('landing.pesanan', compact('pesanans'));
    }

    public function show(string $id)
    {
        $pesanan = Pesanan::with(['toko', 'details.menu'])
            ->where('user_id', auth()->id())
            ->findOrFail($id);

        return view('landing.pesananshow', compact('pesanan'));
    }

    public function uploadBukti(Request $request, string $id): RedirectResponse
    {
        $pesanan = Pesanan::where('user_id', auth()->id())->findOrFail($id);

        if ($pesanan->status !== 'menunggu') {
            return back()->with('error', 'Bukti pembayaran hanya dapat diunggah saat status menunggu.');
        }

        $request->validate([
            'bukti_bayar' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        $path = $request->file('bukti_bayar')->store('bukti-bayar', 'public');

        $pesanan->update(['bukti_bayar' => $path]);

        return back()->with('success', 'Bukti pembayaran berhasil diunggah.');
    }
}
