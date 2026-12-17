<?php

namespace Tests\Feature;

use App\Models\DetailPesanan;
use App\Models\Kategori;
use App\Models\Menu;
use App\Models\Pesanan;
use App\Models\Toko;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StrukPesananTest extends TestCase
{
    use RefreshDatabase;

    private function buatPesanan(User $pelanggan, Toko $toko, string $metode = 'cod', string $status = 'menunggu'): Pesanan
    {
        $kategori = Kategori::create(['nama' => 'Makanan']);
        $menu = Menu::create([
            'kategori_id' => $kategori->id,
            'toko_id'     => $toko->id,
            'nama'        => 'Nasi Goreng Spesial',
            'harga'       => 20000,
            'tersedia'    => true,
        ]);

        // 2 x 20.000 = 40.000, pajak 10% = 4.000, ongkir 2.000 => 46.000
        $pesanan = Pesanan::create([
            'user_id'      => $pelanggan->id,
            'toko_id'      => $toko->id,
            'kode_pesanan' => 'PJ-TEST-0001',
            'total'        => 46000,
            'alamat_kirim' => 'Jl. Melati No. 1',
            'no_hp'        => '08123456789',
            'metode_bayar' => $metode,
            'status'       => $status,
        ]);

        DetailPesanan::create([
            'pesanan_id' => $pesanan->id,
            'menu_id'    => $menu->id,
            'jumlah'     => 2,
            'harga'      => 20000,
            'subtotal'   => 40000,
        ]);

        return $pesanan;
    }

    private function buatToko(?User $pemilik = null): Toko
    {
        return Toko::forceCreate([
            'user_id'        => $pemilik?->id,
            'nama'           => 'Warung Bu Sari',
            'alamat'         => 'Jl. Mawar No. 5',
            'jam_buka'       => '08:00',
            'jam_tutup'      => '21:00',
            'estimasi_menit' => 20,
        ]);
    }

    private function buatUser(string $role = 'pelanggan'): User
    {
        return User::factory()->create(['role' => $role]);
    }

    public function test_modal_struk_tampil_di_detail_pesanan_pelanggan(): void
    {
        $pelanggan = $this->buatUser();
        $pesanan = $this->buatPesanan($pelanggan, $this->buatToko(), 'midtrans', 'diproses');

        $this->actingAs($pelanggan)
            ->get(route('pesanan.show', $pesanan->id))
            ->assertOk()
            ->assertSee('id="modalStruk"', false)
            ->assertSee('Struk Pembayaran')
            ->assertSee('PJ-TEST-0001')
            ->assertSee('Nasi Goreng Spesial')
            ->assertSee('Rp 40.000')
            ->assertSee('Rp 2.000')
            ->assertSee('Rp 4.000')
            ->assertSee('Rp 46.000')
            ->assertSee('Lunas');
    }

    public function test_pesanan_cod_yang_belum_selesai_tampil_sebagai_bukti_pemesanan(): void
    {
        $pelanggan = $this->buatUser();
        $pesanan = $this->buatPesanan($pelanggan, $this->buatToko(), 'cod', 'diproses');

        $this->actingAs($pelanggan)
            ->get(route('pesanan.show', $pesanan->id))
            ->assertOk()
            ->assertSee('Bukti Pemesanan')
            ->assertSee('Bayar di Tempat (COD)')
            ->assertDontSee('Struk Pembayaran');
    }

    public function test_pesanan_cod_selesai_dianggap_lunas(): void
    {
        $pelanggan = $this->buatUser();
        $pesanan = $this->buatPesanan($pelanggan, $this->buatToko(), 'cod', 'selesai');

        $this->actingAs($pelanggan)
            ->get(route('pesanan.show', $pesanan->id))
            ->assertOk()
            ->assertSee('Struk Pembayaran');
    }

    public function test_pesanan_dibatalkan_tidak_menampilkan_modal_struk_ke_pelanggan(): void
    {
        $pelanggan = $this->buatUser();
        $pesanan = $this->buatPesanan($pelanggan, $this->buatToko(), 'cod', 'dibatalkan');

        $this->actingAs($pelanggan)
            ->get(route('pesanan.show', $pesanan->id))
            ->assertOk()
            ->assertDontSee('id="modalStruk"', false);
    }

    public function test_pelanggan_tidak_dapat_membuka_pesanan_milik_orang_lain(): void
    {
        $pemilik = $this->buatUser();
        $penyusup = $this->buatUser();
        $pesanan = $this->buatPesanan($pemilik, $this->buatToko());

        $this->actingAs($penyusup)
            ->get(route('pesanan.show', $pesanan->id))
            ->assertNotFound();
    }

    public function test_restoran_hanya_melihat_struk_pesanan_tokonya_sendiri(): void
    {
        $pelanggan = $this->buatUser();
        $pemilikA = $this->buatUser('restoran');
        $pemilikB = $this->buatUser('restoran');
        $pesananA = $this->buatPesanan($pelanggan, $this->buatToko($pemilikA));

        $this->actingAs($pemilikA)
            ->get(route('admin.pesanan.show', $pesananA->id))
            ->assertOk()
            ->assertSee('id="modalStruk"', false)
            ->assertSee('PJ-TEST-0001');

        $this->buatToko($pemilikB);

        $this->actingAs($pemilikB)
            ->get(route('admin.pesanan.show', $pesananA->id))
            ->assertNotFound();
    }

    public function test_admin_melihat_modal_struk_di_detail_pesanan(): void
    {
        $pelanggan = $this->buatUser();
        $admin = $this->buatUser('admin');
        $pesanan = $this->buatPesanan($pelanggan, $this->buatToko());

        $this->actingAs($admin)
            ->get(route('admin.pesanan.show', $pesanan->id))
            ->assertOk()
            ->assertSee('id="modalStruk"', false)
            ->assertSee('Rp 46.000');
    }
}
