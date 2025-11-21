<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AktivitasPerawatan extends Model
{
    protected $fillable = [
        'aset_gedung_id',
        'aktivitas_1',
        'aktivitas_2',
        'periode',
        'tanggal_mulai',
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
    ];

    public function asetGedung()
    {
        return $this->belongsTo(AsetGedung::class);
    }

    public function jadwalAktivitas()
    {
        return $this->hasMany(JadwalAktivitas::class);
    }
}
