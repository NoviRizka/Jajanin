<?php

namespace App\Models;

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