<?php

namespace App\Models;

use App\Http\Controllers\KeranjangController;
use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    protected $fillable = [
        'user_id', 'toko_id', 'kode_pesanan', 'total', 'alamat_kirim',
        'no_hp', 'catatan', 'metode_bayar', 'bukti_bayar', 'status',
    ];

    public function tandaiDibayar(): void
    {
        $this->update(['status' => 'diproses']);
    }

    public function tolak(): void
    {
        $this->update(['status' => 'dibatalkan']);
    }

    public function sudahUploadBukti(): bool
    {
        return ! empty($this->bukti_bayar);
    }

    /**
     * Rincian biaya untuk struk. Tabel pesanans hanya menyimpan total akhir,
     * jadi subtotal dihitung dari detail, pajak dari tarif keranjang, dan
     * ongkir adalah selisihnya agar jumlah di struk selalu sama dengan total.
     */
    public function rincianBiaya(): array
    {
        $subtotal = (int) $this->details->sum('subtotal');
        $pajak = (int) round($subtotal * KeranjangController::TAX_RATE);
        $ongkir = max(0, (int) $this->total - $subtotal - $pajak);

        return [
            'subtotal' => $subtotal,
            'pajak'    => $pajak,
            'ongkir'   => $ongkir,
            'total'    => (int) $this->total,
        ];
    }

    /**
     * Status pembayaran untuk struk: [label, lunas].
     * - Midtrans dianggap lunas setelah pesanan lolos dari status "menunggu".
     * - COD baru lunas setelah pesanan selesai (bayar di tempat saat diterima).
     */
    public function statusPembayaran(): array
    {
        if ($this->status === 'dibatalkan') {
            return ['Dibatalkan', false];
        }

        if ($this->metode_bayar === 'midtrans') {
            return $this->status === 'menunggu'
                ? ['Menunggu Pembayaran', false]
                : ['Lunas', true];
        }

        return $this->status === 'selesai'
            ? ['Lunas', true]
            : ['Bayar di Tempat (COD)', false];
    }

    public function getMetodeBayarLabelAttribute(): string
    {
        return $this->metode_bayar === 'midtrans' ? 'Midtrans (Pembayaran Online)' : 'COD (Bayar di Tempat)';
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function details()
    {
        return $this->hasMany(DetailPesanan::class);
    }

    public function toko()
    {
        return $this->belongsTo(Toko::class);
    }

    public function scopeUntukToko($query, ?int $tokoId)
    {
        if ($tokoId === null) {
            return $query->whereRaw('1 = 0');
        }

        return $query->where('toko_id', $tokoId);
    }

    public function scopeUntukPengguna($query, $user)
    {
        if ($user && $user->isAdmin()) {
            return $query;
        }

        if ($user && $user->role === 'restoran') {
            return $query->untukToko($user->toko?->id);
        }

        return $query->whereRaw('1 = 0');
    }
}