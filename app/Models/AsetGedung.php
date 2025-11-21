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
    
    /**
     * Relasi dengan AktivitasPerawatan
     */
    public function aktivitasPerawatan()
    {
        return $this->hasMany(AktivitasPerawatan::class, 'aset_gedung_id');
    }

    /**
     * Generate a unique serial number
     * Format: AST-YYYY-XXXXX (e.g., AST-2025-00001)
     */
    public static function generateSerialNumber()
    {
        $year = date('Y');
        $latestAset = self::where('nomor_seri', 'LIKE', "AST-{$year}-%")
            ->orderBy('id', 'desc')
            ->first();

        if ($latestAset) {
            // Extract the sequence number and increment
            $lastNumber = (int) substr($latestAset->nomor_seri, -5);
            $nextNumber = $lastNumber + 1;
        } else {
            $nextNumber = 1;
        }

        return sprintf('AST-%d-%05d', $year, $nextNumber);
    }
}
