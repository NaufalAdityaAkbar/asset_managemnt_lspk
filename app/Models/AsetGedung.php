<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AsetGedung extends Model
{
    protected $fillable = [
        'jenis_aset',
        'lokasi_aset',
        'nama_aset',
        'kategori',
        'merk',
        'nomor_seri',
        'kode_bmn',
        'area_penempatan',
        'tahun_pemasangan',
        'manual_book',
        'foto_aset',
    ];
}
