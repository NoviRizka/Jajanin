<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    protected $fillable = [
        'user_id', 'kode_pesanan', 'total', 'alamat_kirim',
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

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function details()
    {
        return $this->hasMany(DetailPesanan::class);
    }
}