<?php

namespace App\Http\Controllers;

use App\Models\DetailPesanan;
use App\Models\Pesanan;
use Illuminate\Http\JsonResponse;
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
            'metode_bayar' => ['required', 'in:cod,transfer,midtrans'],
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

    public function updateMidtransStatus(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'pesanan_id'         => ['nullable', 'integer'],
            'transaction_status' => ['required', 'string'],
            'order_id'           => ['nullable', 'string'],
        ]);

        $pesanan = null;

        if (!empty($validated['pesanan_id'])) {
            $pesanan = Pesanan::where('user_id', auth()->id())
                ->find($validated['pesanan_id']);
        }

        if (!$pesanan) {
            $pesanan = Pesanan::where('user_id', auth()->id())
                ->where('metode_bayar', 'midtrans')
                ->latest('id')
                ->first();
        }

        if (!$pesanan) {
            return response()->json([
                'message' => 'Data pesanan tidak ditemukan.',
            ], 404);
        }

        $txStatus = $validated['transaction_status'];

        if (in_array($txStatus, ['settlement', 'capture'], true)) {
            $pesanan->status = 'dibayar';
        } elseif ($txStatus === 'pending') {
            $pesanan->status = 'menunggu';
        } elseif (in_array($txStatus, ['deny', 'expire', 'cancel', 'failure'], true)) {
            $pesanan->status = 'dibatalkan';
        }

        $pesanan->save();
        session()->forget('cart');

        return response()->json([
            'message'      => 'Status pesanan diperbarui.',
            'status'       => $pesanan->status,
            'redirect_url' => route('pesanan.show', $pesanan->id),
        ]);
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
}