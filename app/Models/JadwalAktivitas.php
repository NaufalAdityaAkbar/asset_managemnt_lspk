<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class JadwalAktivitas extends Model
{
    protected $fillable = [
        'aktivitas_perawatan_id',
        'tanggal_jadwal',
        'tanggal_jatuh_tempo',
        'status',
        'catatan',
        'tanggal_selesai',
        'persentase_selesai',
        'catatan_teknis',
        'photo_before',
        'photo_after',
        'keterangan_sparepart',
        'approval_status',
        'rejection_reason',
        'approved_at',
        'approved_by',
    ];

    protected $casts = [
        'tanggal_jadwal' => 'date',
        'tanggal_jatuh_tempo' => 'date',
        'tanggal_selesai' => 'datetime',
    ];

    public function aktivitasPerawatan()
    {
        return $this->belongsTo(AktivitasPerawatan::class);
    }

    /**
     * Relationship dengan TindakLanjut
     */
    public function tindakLanjuts()
    {
        return $this->hasMany(TindakLanjut::class);
    }

    /**
     * Scope untuk mendapatkan jadwal yang jatuh tempo segera
     */
    public function scopeNearDueDate($query)
    {
        return $query->whereBetween('tanggal_jatuh_tempo', [
            Carbon::now(),
            Carbon::now()->addDays(3)
        ])->where('status', '!=', 'selesai');
    }

    /**
     * Scope untuk mendapatkan jadwal yang sudah terlewat
     */
    public function scopeOverdue($query)
    {
        return $query->where('tanggal_jatuh_tempo', '<', Carbon::now())
            ->where('status', '!=', 'selesai');
    }

    /**
     * Scope untuk mendapatkan jadwal berdasarkan status
     */
    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Cek apakah jadwal sudah terlewat
     */
    public function isOverdue(): bool
    {
        return $this->status !== 'selesai' && $this->tanggal_jatuh_tempo < Carbon::now();
    }

    /**
     * Cek apakah jadwal akan jatuh tempo dalam 3 hari
     */
    public function isNearDueDate(): bool
    {
        return $this->status !== 'selesai' && 
               $this->tanggal_jatuh_tempo >= Carbon::now() &&
               $this->tanggal_jatuh_tempo <= Carbon::now()->addDays(3);
    }

    /**
     * Get badge color berdasarkan status
     */
    public function getStatusColor(): string
    {
        return match($this->status) {
            'pending' => 'gray',
            'proses' => 'blue',
            'selesai' => 'green',
            default => 'gray'
        };
    }

    /**
     * Get status badge berdasarkan due date
     */
    public function getDueDateBadge(): string
    {
        if ($this->isOverdue()) {
            return 'red';
        }
        if ($this->isNearDueDate()) {
            return 'yellow';
        }
        return 'green';
    }
}
