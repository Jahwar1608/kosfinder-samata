<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kos extends Model
{
    protected $table = 'kos';

    protected $fillable = [
    'nama_kos',
    'foto',
    'alamat',
    'link_lokasi',
    'jarak_km',
    'harga',
    'periode_bayar',
    'fasilitas',
    'aturan',
    'kontak_diizinkan',
];
}