<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TindakLanjut extends Model
{
    protected $table = 'tindak_lanjuts';

    protected $fillable = [
        'jadwal_aktivitas_id',
        'vendor',
        'jenis_perbaikan',
        'biaya',
        'status',
        'catatan',
    ];

    protected $casts = [
        'biaya' => 'decimal:2',
    ];

    /**
     * Relationship dengan JadwalAktivitas
     */
    public function jadwalAktivitas()
    {
        return $this->belongsTo(JadwalAktivitas::class);
    }

    /**
     * Get status badge color
     */
    public function getStatusColor(): string
    {
        return match($this->status) {
            'pending' => 'yellow',
            'berjalan' => 'blue',
            'selesai' => 'green',
            default => 'gray'
        };
    }

    /**
     * Get status badge display text
     */
    public function getStatusDisplay(): string
    {
        return match($this->status) {
            'pending' => '⏳ Pending',
            'berjalan' => '⚙️ Berjalan',
            'selesai' => '✅ Selesai',
            default => 'Unknown'
        };
    }

    /**
     * Scope untuk mendapatkan tindakan yang belum selesai
     */
    public function scopeNotCompleted($query)
    {
        return $query->whereIn('status', ['pending', 'berjalan']);
    }

    /**
     * Scope untuk mendapatkan tindakan berdasarkan status
     */
    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }
}
