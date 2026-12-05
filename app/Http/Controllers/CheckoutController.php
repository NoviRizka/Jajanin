<?php

namespace App\Http\Controllers;

use App\Models\DetailPesanan;
use App\Models\Menu;
use App\Models\Pesanan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function index()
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
            'alamat'       => ['required', 'string'],
            'no_hp'        => ['nullable', 'string', 'max:20'],
            'catatan'      => ['nullable', 'string'],
            'metode_bayar' => ['required', 'in:cod,transfer'],
        ], [
            'alamat.required'       => 'Alamat pengantaran wajib diisi.',
            'metode_bayar.required' => 'Pilih metode pembayaran.',
            'metode_bayar.in'       => 'Metode pembayaran tidak valid.',
        ]);

        $noHp = $data['no_hp'] ?? null;
        $noHp = $noHp ?: auth()->user()->no_hp;

        if (! $noHp) {
            return back()
                ->withErrors(['no_hp' => 'Nomor HP wajib diisi.'])
                ->withInput();
        }

        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect()->route('keranjang.index')->with('error', 'Keranjang masih kosong.');
        }

        $menus = Menu::whereIn('id', array_keys($cart))->get()->keyBy('id');
        $missing = [];
        $invalid = false;

        foreach ($cart as $menuId => $qty) {
            $menu = $menus->get($menuId);

            if (! $menu) {
                $missing[] = $menuId;
                $invalid = true;
                continue;
            }

            if (! $menu->tersedia) {
                $invalid = true;
            }
        }

        if ($invalid) {
            if (! empty($missing)) {
                $cart = array_diff_key($cart, array_flip($missing));
                session(['cart' => $cart]);
            }

            return redirect()->route('keranjang.index')->with('error', 'Ada menu yang sudah tidak tersedia. Silakan periksa kembali keranjang Anda.');
        }

        $summary = KeranjangController::summary();

        $pesanan = DB::transaction(function () use ($data, $noHp, $summary) {
            $pesanan = Pesanan::create([
                'user_id'      => auth()->id(),
                'kode_pesanan' => $this->generateKodePesanan(),
                'total'        => $summary['total'],
                'alamat_kirim' => $data['alamat'],
                'no_hp'        => $noHp,
                'catatan'      => $data['catatan'] ?? null,
                'metode_bayar' => $data['metode_bayar'],
                'status'       => 'menunggu',
            ]);

            foreach ($summary['items'] as $item) {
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

        return redirect()->route('pesanan.show', $pesanan)->with('success', 'Pesanan berhasil dibuat.');
    }

    private function generateKodePesanan(): string
    {
        do {
            $kode = 'PJ' . now()->format('YmdHis') . strtoupper(Str::random(3));
        } while (Pesanan::where('kode_pesanan', $kode)->exists());

        return $kode;
    }
}
