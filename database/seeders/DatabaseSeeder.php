<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\Menu;
use App\Models\Toko;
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

        $kategoris = [
            'Nasi' => Kategori::create(['nama' => 'Nasi']),
            'Ayam' => Kategori::create(['nama' => 'Ayam']),
            'Mie & Bakso' => Kategori::create(['nama' => 'Mie & Bakso']),
            'Kopi & Minuman' => Kategori::create(['nama' => 'Kopi & Minuman']),
            'Camilan' => Kategori::create(['nama' => 'Camilan']),
            'Sate' => Kategori::create(['nama' => 'Sate']),
        ];

        // Pemetaan sementara (nama menu -> file). Menu lain pakai gambar cadangan per kategori.
        $gambarMenu = [
            'Nasi Goreng Spesial' => 'home-1/popular-items1.jpg',
            'Ayam Geprek' => 'home-1/popular-items2.jpg',
            'Mie Ayam Bakso' => 'home-1/popular-items3.jpg',
            'Nasi Ayam Bakar' => 'home-1/popular-items4.jpg',
            'Kentang Goreng' => 'home-1/popular-items5.jpg',
            'Tahu Crispy' => 'home-1/popular-items6.jpg',
            'Pisang Goreng' => 'home-1/super-deals3.jpg',
            'Cireng Isi' => 'home-1/super-deals4.jpg',
            'Es Teh Manis' => 'home-4/our-cafe1.png',
            'Es Jeruk' => 'home-4/our-cafe2.png',
            'Kopi Susu' => 'home-4/our-cafe3.png',
            'Jus Alpukat' => 'home-4/our-cafe4.png',
            'Pancake Madu' => 'inner/shop-grilled3.jpg',
        ];

        // Gambar cadangan bervariasi per kategori (untuk menu tanpa pemetaan khusus).
        $gambarKategori = [
            'Nasi' => 'home-1/popular-items4.jpg',
            'Ayam' => 'home-1/visit1.jpg',
            'Mie & Bakso' => 'home-1/visit2.jpg',
            'Kopi & Minuman' => 'home-4/our-cafe5.png',
            'Camilan' => 'home-1/near1.jpg',
            'Sate' => 'home-1/near2.jpg',
        ];

        $gambarToko = [
            'home-1/restaurant-thumb1.jpg',
            'home-1/restaurant-thumb2.jpg',
            'home-1/restaurant-thumb3.jpg',
            'home-1/restaurant-thumb4.jpg',
            'home-1/visit1.jpg',
            'home-1/visit2.jpg',
        ];

        $dataTokos = [
            [
                'nama' => 'Warung Makan Bu Sari',
                'alamat' => 'Jl. Pandanaran No. 45, Semarang',
                'jam_buka' => '08.00',
                'jam_tutup' => '22.00',
                'rating' => 4.8,
                'estimasi_menit' => 25,
                'deskripsi' => 'Masakan rumahan khas Semarang yang hangat dan menggugah selera.',
                'menus' => [
                    ['nama' => 'Nasi Goreng Spesial', 'harga' => 25000, 'kategori' => 'Nasi', 'deskripsi' => 'Nasi goreng dengan telur, ayam suwir, dan bumbu khas rumahan.'],
                    ['nama' => 'Nasi Ayam Bakar', 'harga' => 28000, 'kategori' => 'Nasi', 'deskripsi' => 'Nasi hangat dengan ayam bakar bumbu manis gurih dan sambal.'],
                    ['nama' => 'Ayam Geprek', 'harga' => 18000, 'kategori' => 'Ayam', 'deskripsi' => 'Ayam goreng krispi yang digeprek dengan sambal pedas segar.'],
                    ['nama' => 'Sayur Asem', 'harga' => 12000, 'kategori' => 'Nasi', 'deskripsi' => 'Sayur asem segar dengan isian sayuran lengkap dan kuah asam gurih.'],
                    ['nama' => 'Tempe Mendoan', 'harga' => 10000, 'kategori' => 'Camilan', 'deskripsi' => 'Tempe mendoan tipis renyah di luar dan lembut di dalam.'],
                    ['nama' => 'Es Teh Manis', 'harga' => 6000, 'kategori' => 'Kopi & Minuman', 'deskripsi' => 'Es teh manis segar pelepas dahaga.'],
                ],
            ],
            [
                'nama' => 'Ayam Geprek Juara',
                'alamat' => 'Jl. Pemuda No. 12, Semarang',
                'jam_buka' => '10.00',
                'jam_tutup' => '22.00',
                'rating' => 4.7,
                'estimasi_menit' => 20,
                'deskripsi' => 'Spesialis ayam geprek dengan berbagai level pedas favorit.',
                'menus' => [
                    ['nama' => 'Ayam Geprek Original', 'harga' => 18000, 'kategori' => 'Ayam', 'deskripsi' => 'Ayam geprek krispi dengan sambal bawang pedas nikmat.'],
                    ['nama' => 'Ayam Geprek Keju', 'harga' => 24000, 'kategori' => 'Ayam', 'deskripsi' => 'Ayam geprek renyah dengan lelehan keju yang gurih.'],
                    ['nama' => 'Ayam Geprek Mozarella', 'harga' => 27000, 'kategori' => 'Ayam', 'deskripsi' => 'Ayam geprek dengan topping mozarella lumer yang menggoda.'],
                    ['nama' => 'Nasi Putih', 'harga' => 5000, 'kategori' => 'Nasi', 'deskripsi' => 'Nasi putih pulen hangat sebagai pelengkap.'],
                    ['nama' => 'Tahu Crispy', 'harga' => 9000, 'kategori' => 'Camilan', 'deskripsi' => 'Tahu goreng crispy dengan bumbu gurih.'],
                    ['nama' => 'Es Jeruk', 'harga' => 7000, 'kategori' => 'Kopi & Minuman', 'deskripsi' => 'Es jeruk peras segar dengan rasa manis asam seimbang.'],
                ],
            ],
            [
                'nama' => 'Bakso Pak Kumis',
                'alamat' => 'Jl. Gajah Mada No. 8, Semarang',
                'jam_buka' => '09.00',
                'jam_tutup' => '21.00',
                'rating' => 4.6,
                'estimasi_menit' => 25,
                'deskripsi' => 'Bakso dan mie legendaris dengan kuah kaldu sapi gurih.',
                'menus' => [
                    ['nama' => 'Bakso Urat', 'harga' => 22000, 'kategori' => 'Mie & Bakso', 'deskripsi' => 'Bakso urat sapi kenyal dengan kuah kaldu hangat.'],
                    ['nama' => 'Bakso Jumbo', 'harga' => 28000, 'kategori' => 'Mie & Bakso', 'deskripsi' => 'Bakso ukuran jumbo dengan isian daging melimpah.'],
                    ['nama' => 'Mie Ayam Bakso', 'harga' => 20000, 'kategori' => 'Mie & Bakso', 'deskripsi' => 'Mie ayam lembut disajikan dengan bakso sapi.'],
                    ['nama' => 'Mie Ayam Pangsit', 'harga' => 21000, 'kategori' => 'Mie & Bakso', 'deskripsi' => 'Mie ayam dengan pangsit goreng renyah.'],
                    ['nama' => 'Pangsit Goreng', 'harga' => 10000, 'kategori' => 'Camilan', 'deskripsi' => 'Pangsit goreng renyah cocok sebagai camilan.'],
                    ['nama' => 'Es Teh Jumbo', 'harga' => 8000, 'kategori' => 'Kopi & Minuman', 'deskripsi' => 'Es teh manis ukuran jumbo yang menyegarkan.'],
                ],
            ],
            [
                'nama' => 'Kopi Senja',
                'alamat' => 'Jl. Sultan Agung No. 33, Semarang',
                'jam_buka' => '08.00',
                'jam_tutup' => '23.00',
                'rating' => 4.9,
                'estimasi_menit' => 15,
                'deskripsi' => 'Kedai kopi nyaman dengan racikan kopi dan minuman segar.',
                'menus' => [
                    ['nama' => 'Kopi Susu', 'harga' => 18000, 'kategori' => 'Kopi & Minuman', 'deskripsi' => 'Kopi susu creamy dengan perpaduan espresso dan susu segar.'],
                    ['nama' => 'Es Kopi Gula Aren', 'harga' => 20000, 'kategori' => 'Kopi & Minuman', 'deskripsi' => 'Es kopi susu dengan gula aren khas yang manis legit.'],
                    ['nama' => 'Americano', 'harga' => 17000, 'kategori' => 'Kopi & Minuman', 'deskripsi' => 'Kopi hitam americano dengan aroma espresso yang kuat.'],
                    ['nama' => 'Teh Tarik', 'harga' => 15000, 'kategori' => 'Kopi & Minuman', 'deskripsi' => 'Teh tarik hangat dengan busa lembut dan manis pas.'],
                    ['nama' => 'Jus Alpukat', 'harga' => 18000, 'kategori' => 'Kopi & Minuman', 'deskripsi' => 'Jus alpukat kental segar dengan sentuhan coklat.'],
                    ['nama' => 'Roti Bakar Coklat', 'harga' => 15000, 'kategori' => 'Camilan', 'deskripsi' => 'Roti bakar hangat dengan olesan coklat lumer.'],
                ],
            ],
            [
                'nama' => 'Martabak dan Camilan Abang',
                'alamat' => 'Jl. Veteran No. 21, Semarang',
                'jam_buka' => '16.00',
                'jam_tutup' => '23.00',
                'rating' => 4.5,
                'estimasi_menit' => 30,
                'deskripsi' => 'Pusat martabak dan camilan malam favorit keluarga.',
                'menus' => [
                    ['nama' => 'Martabak Manis Coklat Keju', 'harga' => 35000, 'kategori' => 'Camilan', 'deskripsi' => 'Martabak manis tebal dengan topping coklat dan keju melimpah.'],
                    ['nama' => 'Martabak Telur', 'harga' => 32000, 'kategori' => 'Camilan', 'deskripsi' => 'Martabak telur gurih dengan isian daging dan daun bawang.'],
                    ['nama' => 'Pisang Goreng', 'harga' => 12000, 'kategori' => 'Camilan', 'deskripsi' => 'Pisang goreng renyah manis yang cocok dinikmati hangat.'],
                    ['nama' => 'Cireng Isi', 'harga' => 10000, 'kategori' => 'Camilan', 'deskripsi' => 'Cireng kenyal dengan isian pedas gurih.'],
                    ['nama' => 'Kentang Goreng', 'harga' => 14000, 'kategori' => 'Camilan', 'deskripsi' => 'Kentang goreng renyah dengan bumbu gurih.'],
                    ['nama' => 'Pancake Madu', 'harga' => 20000, 'kategori' => 'Camilan', 'deskripsi' => 'Pancake lembut dengan siraman madu manis.'],
                ],
            ],
            [
                'nama' => 'Sate Madura Cak Imam',
                'alamat' => 'Jl. Kaligarang No. 17, Semarang',
                'jam_buka' => '15.00',
                'jam_tutup' => '23.00',
                'rating' => 4.7,
                'estimasi_menit' => 30,
                'deskripsi' => 'Sate dan hidangan khas Madura dengan bumbu kacang mantap.',
                'menus' => [
                    ['nama' => 'Sate Ayam', 'harga' => 25000, 'kategori' => 'Sate', 'deskripsi' => 'Sate ayam empuk dengan bumbu kacang khas Madura.'],
                    ['nama' => 'Sate Kambing', 'harga' => 35000, 'kategori' => 'Sate', 'deskripsi' => 'Sate kambing empuk dengan kecap dan irisan bawang.'],
                    ['nama' => 'Lontong', 'harga' => 5000, 'kategori' => 'Nasi', 'deskripsi' => 'Lontong pulen sebagai pendamping sate.'],
                    ['nama' => 'Soto Ayam', 'harga' => 18000, 'kategori' => 'Nasi', 'deskripsi' => 'Soto ayam hangat dengan kuah kuning gurih.'],
                    ['nama' => 'Gule Kambing', 'harga' => 30000, 'kategori' => 'Sate', 'deskripsi' => 'Gule kambing berempah dengan kuah santan gurih.'],
                    ['nama' => 'Es Degan', 'harga' => 10000, 'kategori' => 'Kopi & Minuman', 'deskripsi' => 'Es degan segar dengan sirup manis alami.'],
                ],
            ],
        ];

        foreach ($dataTokos as $index => $dataToko) {
            $toko = Toko::create([
                'nama' => $dataToko['nama'],
                'alamat' => $dataToko['alamat'],
                'gambar' => $gambarToko[$index % count($gambarToko)],
                'jam_buka' => $dataToko['jam_buka'],
                'jam_tutup' => $dataToko['jam_tutup'],
                'rating' => $dataToko['rating'],
                'estimasi_menit' => $dataToko['estimasi_menit'],
                'deskripsi' => $dataToko['deskripsi'],
            ]);

            foreach ($dataToko['menus'] as $menuData) {
                $kategori = $kategoris[$menuData['kategori']];
                Menu::create([
                    'kategori_id' => $kategori->id,
                    'toko_id' => $toko->id,
                    'nama' => $menuData['nama'],
                    'deskripsi' => $menuData['deskripsi'],
                    'harga' => $menuData['harga'],
                    'gambar' => $gambarMenu[$menuData['nama']] ?? $gambarKategori[$menuData['kategori']],
                    'tersedia' => true,
                ]);
            }
        }
    }
}
