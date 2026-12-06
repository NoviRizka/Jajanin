<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class KeranjangController extends Controller
{
    public const DISCOUNT = 0;
    public const SHIPPING = 2000;
    public const TAX_RATE = 0.10;

    public function index()
    {
        $summary = self::summary();

        return view('landing.keranjang', [
            'cartItems' => $summary['items'],
            'subtotal'  => $summary['subtotal'],
            'discount'  => self::DISCOUNT,
            'shipping'  => self::SHIPPING,
            'tax'       => $summary['tax'],
            'total'     => $summary['total'],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'menu_id' => ['required', 'integer', 'exists:menus,id'],
            'qty'     => ['required', 'integer', 'min:1', 'max:99'],
        ]);

        $menu = Menu::find($data['menu_id']);

        if (! $menu || ! $menu->tersedia) {
            return back()->with('error', 'Menu tidak tersedia.');
        }

        $cart = session('cart', []);
        if (! empty($cart)) {
            $existingMenu = Menu::whereIn('id', array_keys($cart))->first();
            if ($existingMenu && $existingMenu->toko_id && $menu->toko_id && $existingMenu->toko_id !== $menu->toko_id) {
                return back()->with('error', 'Keranjang hanya boleh berisi menu dari satu toko. Kosongkan keranjang dulu untuk ganti toko.');
            }
        }

        $cart[$menu->id] = min(99, ($cart[$menu->id] ?? 0) + (int) $data['qty']);
        session(['cart' => $cart]);

        return back()->with('success', 'Menu ditambahkan ke keranjang.');
    }

    public function update(Request $request, Menu $menu): RedirectResponse
    {
        $data = $request->validate([
            'qty' => ['required', 'integer', 'min:1', 'max:99'],
        ]);

        $cart = session('cart', []);

        if (! array_key_exists($menu->id, $cart)) {
            return back()->with('error', 'Menu tidak ada di keranjang.');
        }

        $cart[$menu->id] = (int) $data['qty'];
        session(['cart' => $cart]);

        return back()->with('success', 'Jumlah menu diperbarui.');
    }

    public function destroy(Menu $menu): RedirectResponse
    {
        $cart = session('cart', []);
        unset($cart[$menu->id]);
        session(['cart' => $cart]);

        return back()->with('success', 'Menu dihapus dari keranjang.');
    }

    public function clear(): RedirectResponse
    {
        session()->forget('cart');

        return back()->with('success', 'Keranjang dikosongkan.');
    }

    public static function summary(): array
    {
        $cart = session('cart', []);
        $items = [];
        $subtotal = 0;

        if (! empty($cart)) {
            $menus = Menu::whereIn('id', array_keys($cart))->get()->keyBy('id');

            foreach ($cart as $menuId => $qty) {
                $menu = $menus->get($menuId);

                if (! $menu) {
                    continue;
                }

                $lineSubtotal = (int) $menu->harga * (int) $qty;
                $subtotal += $lineSubtotal;

                $items[] = [
                    'menu'     => $menu,
                    'menu_id'  => $menu->id,
                    'qty'      => (int) $qty,
                    'harga'    => (int) $menu->harga,
                    'subtotal' => $lineSubtotal,
                ];
            }
        }

        $discount = self::DISCOUNT;
        $shipping = self::SHIPPING;
        $tax = (int) round(($subtotal - $discount) * self::TAX_RATE);
        $total = $subtotal - $discount + $shipping + $tax;

        return [
            'items'    => $items,
            'subtotal' => $subtotal,
            'tax'      => $tax,
            'total'    => $total,
        ];
    }
}
