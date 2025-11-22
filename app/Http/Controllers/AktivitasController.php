<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\JadwalAktivitas;
use App\Models\AktivitasPerawatan;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AktivitasController extends Controller
{
    /**
     * Tampilkan list aktivitas dengan jadwal
     */
    public function index()
    {
        // Ambil jadwal untuk admin-gedung yang login
        $jadwals = JadwalAktivitas::with('aktivitasPerawatan.asetGedung')
            ->orderBy('tanggal_jatuh_tempo', 'asc')
            ->paginate(20);

        // Summary data
        $summary = [
            'pending' => JadwalAktivitas::where('status', 'pending')->count(),
            'proses' => JadwalAktivitas::where('status', 'proses')->count(),
            'selesai' => JadwalAktivitas::where('status', 'selesai')->count(),
            'overdue' => JadwalAktivitas::overdue()->count(),
            'near_due' => JadwalAktivitas::nearDueDate()->count(),
        ];

        return view('admin.gedung.aktivitas.index', compact('jadwals', 'summary'));
    }

    /**
     * Tampilkan detail jadwal aktivitas
     */
    public function show(JadwalAktivitas $jadwal)
    {
        $jadwal->load('aktivitasPerawatan.asetGedung');
        return view('admin.gedung.aktivitas.show', compact('jadwal'));
    }

    /**
     * Update status jadwal
     */
    public function updateStatus(Request $request, JadwalAktivitas $jadwal)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,proses,selesai',
            'persentase_selesai' => 'nullable|integer|min:0|max:100',
            'catatan' => 'nullable|string|max:500',
        ]);

        $jadwal->update([
            'status' => $validated['status'],
            'persentase_selesai' => $validated['persentase_selesai'] ?? $jadwal->persentase_selesai,
            'catatan' => $validated['catatan'] ?? $jadwal->catatan,
        ]);

        if ($validated['status'] === 'selesai') {
            $jadwal->update([
                'tanggal_selesai' => now(),
                'persentase_selesai' => 100,
            ]);
        }

        return back()->with('success', 'Status aktivitas berhasil diperbarui');
    }

    /**
     * Approve data teknis dari karyawan
     */
    public function approveTechnicalData(JadwalAktivitas $jadwal)
    {
        // Validasi: harus ada data teknis
        if (!$jadwal->catatan_teknis || !$jadwal->photo_before) {
            return back()->with('error', 'Data teknis belum lengkap. Karyawan harus mengisi catatan teknis dan upload photo before.');
        }

        $jadwal->update([
            'approval_status' => 'approved',
            'approved_at' => now(),
            'approved_by' => auth()->id(),
            'rejection_reason' => null,
        ]);

        return back()->with('success', '✓ Data teknis berhasil di-approve!');
    }

    /**
     * Reject data teknis dari karyawan
     */
    public function rejectTechnicalData(Request $request, JadwalAktivitas $jadwal)
    {
        $validated = $request->validate([
            'rejection_reason' => 'required|string|max:500',
        ]);

        $jadwal->update([
            'approval_status' => 'rejected',
            'rejection_reason' => $validated['rejection_reason'],
            'approved_at' => null,
            'approved_by' => null,
        ]);

        return back()->with('success', 'Data teknis di-reject. Karyawan harus input ulang.');
    }


    /**
     * Filter jadwal berdasarkan status
     */
    public function filterByStatus(Request $request)
    {
        $status = $request->query('status');
        $sort = $request->query('sort', 'tanggal_jatuh_tempo');

        $query = JadwalAktivitas::with('aktivitasPerawatan.asetGedung');

        if ($status && in_array($status, ['pending', 'proses', 'selesai'])) {
            $query->where('status', $status);
        }

        $jadwals = $query->orderBy($sort, 'asc')->paginate(20);

        return view('admin.gedung.aktivitas.index', compact('jadwals'));
    }

    /**
     * Tampilkan jadwal yang mendekati jatuh tempo
     */
    public function nearDueDate()
    {
        $jadwals = JadwalAktivitas::nearDueDate()
            ->with('aktivitasPerawatan.asetGedung')
            ->orderBy('tanggal_jatuh_tempo', 'asc')
            ->paginate(20);

        $summary = [
            'pending' => JadwalAktivitas::where('status', 'pending')->count(),
            'proses' => JadwalAktivitas::where('status', 'proses')->count(),
            'selesai' => JadwalAktivitas::where('status', 'selesai')->count(),
            'overdue' => JadwalAktivitas::overdue()->count(),
            'near_due' => JadwalAktivitas::nearDueDate()->count(),
        ];

        return view('admin.gedung.aktivitas.near-due', compact('jadwals', 'summary'));
    }

    /**
     * Tampilkan jadwal yang sudah terlewat
     */
    public function overdue()
    {
        $jadwals = JadwalAktivitas::overdue()
            ->with('aktivitasPerawatan.asetGedung')
            ->orderBy('tanggal_jatuh_tempo', 'asc')
            ->paginate(20);

        $summary = [
            'pending' => JadwalAktivitas::where('status', 'pending')->count(),
            'proses' => JadwalAktivitas::where('status', 'proses')->count(),
            'selesai' => JadwalAktivitas::where('status', 'selesai')->count(),
            'overdue' => JadwalAktivitas::overdue()->count(),
            'near_due' => JadwalAktivitas::nearDueDate()->count(),
        ];

        return view('admin.gedung.aktivitas.overdue', compact('jadwals', 'summary'));
    }

    /**
     * Get data untuk sidebar widget
     */
    public function getSidebarData()
    {
        $data = [
            'pending' => JadwalAktivitas::where('status', 'pending')->count(),
            'proses' => JadwalAktivitas::where('status', 'proses')->count(),
            'selesai' => JadwalAktivitas::where('status', 'selesai')->count(),
            'overdue' => JadwalAktivitas::overdue()->count(),
            'near_due' => JadwalAktivitas::nearDueDate()->count(),
            'recent' => JadwalAktivitas::with('aktivitasPerawatan')
                ->whereNotIn('status', ['selesai'])
                ->orderBy('tanggal_jatuh_tempo', 'asc')
                ->limit(5)
                ->get(),
        ];

        // Get activities due within 1 day (24 hours)
        $dueSoon = JadwalAktivitas::with('aktivitasPerawatan.asetGedung')
            ->where('status', '!=', 'selesai')
            ->whereBetween('tanggal_jatuh_tempo', [
                Carbon::now(),
                Carbon::now()->addDay()
            ])
            ->orderBy('tanggal_jatuh_tempo', 'asc')
            ->get()
            ->map(function ($jadwal) {
                return [
                    'id' => $jadwal->id,
                    'aktivitas_1' => $jadwal->aktivitasPerawatan->aktivitas_1,
                    'aset_nama' => $jadwal->aktivitasPerawatan->asetGedung->nama_aset ?? 'N/A',
                    'tanggal_jatuh_tempo' => $jadwal->tanggal_jatuh_tempo->format('d M Y'),
                    'time_remaining' => $jadwal->tanggal_jatuh_tempo->diffForHumans(),
                ];
            });

        // Get overdue activities
        $overdueList = JadwalAktivitas::with('aktivitasPerawatan.asetGedung')
            ->where('status', '!=', 'selesai')
            ->where('tanggal_jatuh_tempo', '<', Carbon::now())
            ->orderBy('tanggal_jatuh_tempo', 'asc')
            ->get()
            ->map(function ($jadwal) {
                return [
                    'id' => $jadwal->id,
                    'aktivitas_1' => $jadwal->aktivitasPerawatan->aktivitas_1,
                    'aset_nama' => $jadwal->aktivitasPerawatan->asetGedung->nama_aset ?? 'N/A',
                    'tanggal_jatuh_tempo' => $jadwal->tanggal_jatuh_tempo->format('d M Y'),
                    'time_remaining' => $jadwal->tanggal_jatuh_tempo->diffForHumans(),
                ];
            });

        $data['due_soon'] = $dueSoon;
        $data['overdue_list'] = $overdueList;

        return response()->json($data);
    }
}
