<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\Menu;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun admin
        User::create([
            'name' => 'Admin Jajanin',
            'email' => 'admin@jajanin.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Akun pelanggan contoh
        User::create([
            'name' => 'Pelanggan Contoh',
            'email' => 'pelanggan@jajanin.com',
            'password' => Hash::make('password'),
            'role' => 'pelanggan',
            'no_hp' => '081234567890',
            'alamat' => 'Jl. Pandanaran No. 1, Semarang',
        ]);

        // Kategori + menu
        $data = [
            'Makanan Berat' => [
                ['Nasi Goreng Spesial', 22000],
                ['Ayam Geprek', 20000],
                ['Mie Ayam Bakso', 18000],
                ['Nasi Ayam Bakar', 25000],
            ],
            'Cemilan' => [
                ['Kentang Goreng', 15000],
                ['Tahu Crispy', 12000],
                ['Pisang Goreng', 10000],
                ['Cireng Isi', 12000],
            ],
            'Minuman' => [
                ['Es Teh Manis', 5000],
                ['Es Jeruk', 8000],
                ['Kopi Susu', 15000],
                ['Jus Alpukat', 15000],
            ],
            'Dessert' => [
                ['Es Krim Coklat', 12000],
                ['Puding Caramel', 10000],
                ['Pancake Madu', 18000],
            ],
        ];

        foreach ($data as $namaKategori => $menus) {
            $kategori = Kategori::create(['nama' => $namaKategori]);

            foreach ($menus as [$nama, $harga]) {
                Menu::create([
                    'kategori_id' => $kategori->id,
                    'nama' => $nama,
                    'deskripsi' => 'Menu ' . $nama . ' yang lezat dan diantar hangat ke rumahmu.',
                    'harga' => $harga,
                    'tersedia' => true,
                ]);
            }
        }
    }
}