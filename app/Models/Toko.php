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

    public function menus()
    {
        return $this->hasMany(Menu::class);
    }
}
