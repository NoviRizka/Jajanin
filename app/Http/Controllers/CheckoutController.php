<?php

namespace App\Http\Controllers;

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
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'total' => ['required', 'numeric', 'min:1'],
            'items' => ['required', 'string'],
        ]);

        Config::$serverKey = config('services.midtrans.server_key');
        Config::$isProduction = (bool) config('services.midtrans.is_production');
        Config::$isSanitized = true;
        Config::$is3ds = true;

        $decodedItems = json_decode($validated['items'], true) ?? [];
        $itemDetails = array_map(function ($item, $index) {
            return [
                'id' => (string) ($item['id'] ?? ('ITEM-' . ($index + 1))),
                'price' => (int) ($item['price'] ?? 0),
                'quantity' => (int) ($item['quantity'] ?? 1),
                'name' => substr((string) ($item['name'] ?? 'Produk'), 0, 50),
            ];
        }, $decodedItems, array_keys($decodedItems));

        $params = [
            'transaction_details' => [
                'order_id' => 'ORDER-' . now()->format('YmdHis') . '-' . rand(100, 999),
                'gross_amount' => (int) $validated['total'],
            ],
            'item_details' => $itemDetails,
            'customer_details' => [
                'first_name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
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
                'message' => 'Gagal membuat transaksi Midtrans: ' . $e->getMessage(),
            ], 500);
        }
    }
}