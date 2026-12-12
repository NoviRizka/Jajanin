<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Midtrans\Config;
use Midtrans\Snap;
use Throwable;

class CheckoutController extends Controller
{
    public function createSnapToken(Request $request)
    {
        $validated = $request->validate([
            'pesanan_id' => ['required', 'integer'],
        ]);

        $pesanan = Pesanan::with(['details.menu'])
            ->where('user_id', auth()->id())
            ->findOrFail($validated['pesanan_id']);

        if ($pesanan->status !== 'menunggu' || $pesanan->metode_bayar !== 'midtrans') {
            return response()->json([
                'message' => 'Pesanan ini tidak dapat dibayar.',
            ], 422);
        }

        Config::$serverKey = config('services.midtrans.server_key');
        Config::$isProduction = (bool) config('services.midtrans.is_production');
        Config::$isSanitized = true;
        Config::$is3ds = true;

        $itemDetails = $pesanan->details->map(function ($detail) {
            return [
                'id'       => (string) $detail->menu_id,
                'price'    => (int) $detail->harga,
                'quantity' => (int) $detail->jumlah,
                'name'     => substr((string) ($detail->menu->nama ?? 'Menu Jajanin'), 0, 50),
            ];
        })->values();

        $grossAmount = (int) $pesanan->total;
        $itemsTotal = (int) $itemDetails->sum(fn ($item) => $item['price'] * $item['quantity']);
        $extraCharge = $grossAmount - $itemsTotal;

        if ($extraCharge !== 0) {
            $itemDetails->push([
                'id'       => 'ONGKIR-PAJAK',
                'price'    => $extraCharge,
                'quantity' => 1,
                'name'     => 'Ongkir & Pajak',
            ]);
        }

        $params = [
            'transaction_details' => [
                'order_id'     => $pesanan->kode_pesanan,
                'gross_amount' => $grossAmount,
            ],
            'item_details' => $itemDetails->all(),
            'customer_details' => [
                'first_name' => auth()->user()->name ?: 'Pelanggan Jajanin',
                'email'      => auth()->user()->email,
                'phone'      => $pesanan->no_hp,
            ],
        ];

        try {
            $snapToken = Snap::getSnapToken($params);

            return response()->json([
                'token' => $snapToken,
            ]);
        } catch (Throwable $e) {
            Log::error('Midtrans Snap Token Error: ' . $e->getMessage());

            return response()->json([
                'message' => 'Gagal membuat transaksi Midtrans.',
            ], 500);
        }
    }
}
