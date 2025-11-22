<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\JadwalAktivitas;
use Illuminate\Support\Facades\Storage;

class KaryawanGedungController extends Controller
{
    /**
     * Tampilkan list aktivitas untuk karyawan
     */
    public function index()
    {
        $jadwals = JadwalAktivitas::with('aktivitasPerawatan.asetGedung')
            ->whereIn('status', ['pending', 'proses'])
            ->orderBy('tanggal_jatuh_tempo', 'asc')
            ->paginate(20);

        $summary = [
            'pending' => JadwalAktivitas::where('status', 'pending')->count(),
            'proses' => JadwalAktivitas::where('status', 'proses')->count(),
            'selesai' => JadwalAktivitas::where('status', 'selesai')->count(),
        ];

        return view('karyawan.gedung.aktivitas.index', compact('jadwals', 'summary'));
    }

    /**
     * Tampilkan detail jadwal untuk input
     */
    public function show(JadwalAktivitas $jadwal)
    {
        $jadwal->load('aktivitasPerawatan.asetGedung');
        return view('karyawan.gedung.aktivitas.show', compact('jadwal'));
    }

    /**
     * Update data teknis oleh karyawan
     */
    public function updateTechnicalData(Request $request, JadwalAktivitas $jadwal)
    {
        $validated = $request->validate([
            'catatan_teknis' => 'nullable|string|max:2000',
            'photo_before' => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
            'photo_after' => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
            'keterangan_sparepart' => 'nullable|string|max:2000',
            'status' => 'required|in:pending,proses,selesai',
            'persentase_selesai' => 'nullable|integer|min:0|max:100',
        ]);

        // Handle photo before upload
        if ($request->hasFile('photo_before')) {
            // Delete old photo if exists
            if ($jadwal->photo_before) {
                Storage::disk('public')->delete($jadwal->photo_before);
            }
            $validated['photo_before'] = $request->file('photo_before')->store('perawatan/before', 'public');
        }

        // Handle photo after upload
        if ($request->hasFile('photo_after')) {
            // Delete old photo if exists
            if ($jadwal->photo_after) {
                Storage::disk('public')->delete($jadwal->photo_after);
            }
            $validated['photo_after'] = $request->file('photo_after')->store('perawatan/after', 'public');
        }

        // Reset approval status to pending when karyawan updates data
        // This is important especially when data was rejected
        $validated['approval_status'] = 'pending';
        $validated['rejection_reason'] = null;
        $validated['approved_at'] = null;
        $validated['approved_by'] = null;

        // Update status
        $jadwal->update($validated);

        // If status is selesai, set completion date and percentage
        if ($validated['status'] === 'selesai') {
            $jadwal->update([
                'tanggal_selesai' => now(),
                'persentase_selesai' => 100,
            ]);
        }

        return redirect()->route('karyawan.gedung.aktivitas.show', $jadwal->id)
            ->with('success', 'Data teknis berhasil diperbarui');
    }

    /**
     * Start working on aktivitas (change status from pending to proses)
     */
    public function startWork(JadwalAktivitas $jadwal)
    {
        // Only allow if status is pending
        if ($jadwal->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'Aktivitas ini sudah dimulai atau selesai'
            ], 400);
        }

        // Update status to proses
        $jadwal->update([
            'status' => 'proses'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Status berhasil diubah menjadi "Sedang Proses"'
        ]);
    }

    /**
     * Dashboard karyawan
     */
    public function dashboard()
    {
        $stats = [
            'pending' => JadwalAktivitas::where('status', 'pending')->count(),
            'proses' => JadwalAktivitas::where('status', 'proses')->count(),
            'selesai_today' => JadwalAktivitas::where('status', 'selesai')
                ->whereDate('tanggal_selesai', today())
                ->count(),
        ];

        $recentTasks = JadwalAktivitas::with('aktivitasPerawatan.asetGedung')
            ->whereIn('status', ['pending', 'proses'])
            ->orderBy('tanggal_jatuh_tempo', 'asc')
            ->limit(5)
            ->get();

        return view('karyawan.gedung.dashboard', compact('stats', 'recentTasks'));
    }
}
