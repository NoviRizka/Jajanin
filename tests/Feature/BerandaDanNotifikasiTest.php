<?php

namespace Tests\Feature;

use App\Models\Kategori;
use App\Models\Menu;
use App\Models\Toko;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BerandaDanNotifikasiTest extends TestCase
{
    use RefreshDatabase;

    private function buatToko(string $nama): Toko
    {
        return Toko::forceCreate([
            'nama'           => $nama,
            'alamat'         => 'Jl. Uji No. 1',
            'jam_buka'       => '08:00',
            'jam_tutup'      => '21:00',
            'estimasi_menit' => 20,
        ]);
    }

    private function buatMenu(Toko $toko, Kategori $kategori, string $nama, bool $tersedia = true): Menu
    {
        return Menu::create([
            'kategori_id' => $kategori->id,
            'toko_id'     => $toko->id,
            'nama'        => $nama,
            'harga'       => 15000,
            'tersedia'    => $tersedia,
        ]);
    }

    public function test_ikon_kategori_di_beranda_mengarah_ke_daftar_toko_terfilter(): void
    {
        $nasi = Kategori::create(['nama' => 'Nasi']);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee(route('toko.index', ['kategori' => $nasi->id]), false);
    }

    public function test_daftar_toko_difilter_berdasarkan_kategori_dan_menu_tersedia(): void
    {
        $nasi = Kategori::create(['nama' => 'Nasi']);
        $ayam = Kategori::create(['nama' => 'Ayam']);

        $tokoNasi = $this->buatToko('Warung Nasi Uji');
        $tokoAyam = $this->buatToko('Warung Ayam Uji');
        $tokoHabis = $this->buatToko('Warung Habis Uji');

        $this->buatMenu($tokoNasi, $nasi, 'Nasi Rames');
        $this->buatMenu($tokoAyam, $ayam, 'Ayam Geprek');
        $this->buatMenu($tokoHabis, $nasi, 'Nasi Habis', false);

        $this->get(route('toko.index', ['kategori' => $nasi->id]))
            ->assertOk()
            ->assertSee('Warung Nasi Uji')
            ->assertDontSee('Warung Ayam Uji')
            ->assertDontSee('Warung Habis Uji')
            ->assertSee('Tampilkan semua toko');
    }

    public function test_daftar_toko_tanpa_filter_menampilkan_semua_toko(): void
    {
        $nasi = Kategori::create(['nama' => 'Nasi']);
        $ayam = Kategori::create(['nama' => 'Ayam']);
        $this->buatMenu($this->buatToko('Warung Nasi Uji'), $nasi, 'Nasi Rames');
        $this->buatMenu($this->buatToko('Warung Ayam Uji'), $ayam, 'Ayam Geprek');

        $this->get(route('toko.index'))
            ->assertOk()
            ->assertSee('Warung Nasi Uji')
            ->assertSee('Warung Ayam Uji');
    }

    public function test_kategori_tidak_ada_tidak_memfilter(): void
    {
        $nasi = Kategori::create(['nama' => 'Nasi']);
        $this->buatMenu($this->buatToko('Warung Nasi Uji'), $nasi, 'Nasi Rames');

        $this->get(route('toko.index', ['kategori' => 9999]))
            ->assertOk()
            ->assertSee('Warung Nasi Uji');
    }

    public function test_halaman_toko_menampilkan_hanya_menu_pada_kategori_terpilih(): void
    {
        $nasi = Kategori::create(['nama' => 'Nasi']);
        $minum = Kategori::create(['nama' => 'Minuman']);
        $toko = $this->buatToko('Warung Campur Uji');
        $this->buatMenu($toko, $nasi, 'Nasi Pecel Uji');
        $this->buatMenu($toko, $minum, 'Es Teh Uji');

        $this->get(route('toko.show', ['toko' => $toko, 'kategori' => $nasi->id]))
            ->assertOk()
            ->assertSee('Nasi Pecel Uji')
            ->assertDontSee('Es Teh Uji')
            ->assertSee('Tampilkan semua menu');

        $this->get(route('toko.show', $toko))
            ->assertOk()
            ->assertSee('Nasi Pecel Uji')
            ->assertSee('Es Teh Uji');
    }

    public function test_sidebar_hanya_berisi_menu_yang_punya_tujuan(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Semua Toko')
            ->assertSee('Pesanan Saya')
            ->assertDontSee('Artikel Standar')
            ->assertDontSee('Lacak Pesanan')
            ->assertDontSee('Detail Restoran 01')
            ->assertDontSee('Tanya Jawab');
    }

    public function test_pesan_sukses_ditampilkan_sebagai_popup_bukan_banner(): void
    {
        $this->withSession(['success' => 'Menu ditambahkan ke keranjang.'])
            ->get(route('home'))
            ->assertOk()
            ->assertSee('Menu ditambahkan ke keranjang.')
            ->assertSee('popup.sukses', false)
            ->assertDontSee('alert alert-success', false);
    }

    public function test_pesan_error_ditampilkan_sebagai_popup(): void
    {
        $this->withSession(['error' => 'Keranjang masih kosong.'])
            ->get(route('home'))
            ->assertOk()
            ->assertSee('Keranjang masih kosong.')
            ->assertSee('popup.daftar', false)
            ->assertDontSee('alert alert-danger', false);
    }

    public function test_error_validasi_login_tampil_sebagai_popup_tanpa_banner_ganda(): void
    {
        $this->followingRedirects()
            ->from(route('login'))
            ->post(route('login.store'), ['email' => '', 'password' => ''])
            ->assertOk()
            ->assertSee('Periksa Kembali')
            ->assertDontSee('alert alert-danger', false);
    }

    public function test_halaman_tanpa_pesan_tidak_memuat_skrip_notifikasi(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertDontSee('Periksa Kembali');
    }
}
