<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Toko extends Model
{
    protected $fillable = [
        'nama',
        'alamat',
        'gambar',
        'jam_buka',
        'jam_tutup',
        'rating',
        'estimasi_menit',
        'deskripsi',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function menus()
    {
        return $this->hasMany(Menu::class);
    }

    public function pesanans()
    {
        return $this->hasMany(Pesanan::class);
    }

    public function getGambarUrlAttribute(): ?string
    {
        if (! $this->gambar) {
            return null;
        }

        if (file_exists(storage_path('app/public/' . $this->gambar))) {
            return asset('storage/' . $this->gambar);
        }

        $path = 'landing/assets/img/' . $this->gambar;

        if (file_exists(public_path($path))) {
            return asset($path);
        }

        return null;
    }
}
