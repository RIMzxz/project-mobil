<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mobil extends Model
{
    protected $fillable = [
        'merk',
        'model',
        'tahun',
        'warna',
        'harga',
        'tipe_bahan_bakar',
        'kapasitas_mesin',
        'jumlah_tempat_duduk',
        'transmisi',
        'kilometer',
        'deskripsi',
        'gambar',
        'nomor_plat',
        'nomor_rangka',
        'nomor_mesin',
        'tersedia',
        'tanggal_masuk',
    ];

    protected $casts = [
        'harga' => 'decimal:2',
        'tersedia' => 'boolean',
        'tanggal_masuk' => 'datetime',
    ];
}
