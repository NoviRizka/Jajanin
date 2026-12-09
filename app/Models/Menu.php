<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Menu extends Model
{
    protected $fillable = ['kategori_id', 'toko_id', 'nama', 'deskripsi', 'harga', 'gambar', 'tersedia'];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    public function toko()
    {
        return $this->belongsTo(Toko::class);
    }

    public function scopeUntukPengguna($query, $user)
    {
        if ($user && $user->isAdmin()) {
            return $query;
        }

        if ($user && $user->role === 'restoran') {
            $tokoId = $user->toko?->id;

            return $tokoId ? $query->where('toko_id', $tokoId) : $query->whereRaw('1 = 0');
        }

        return $query->whereRaw('1 = 0');
    }

    public function getGambarUrlAttribute(): string
    {
        if ($this->gambar && Storage::disk('public')->exists($this->gambar)) {
            return asset('storage/' . $this->gambar);
        }

        $path = 'landing/assets/img/' . $this->gambar;

        if ($this->gambar && file_exists(public_path($path))) {
            return asset($path);
        }

        return asset('landing/assets/img/home-1/popular-items1.jpg');
    }
}
