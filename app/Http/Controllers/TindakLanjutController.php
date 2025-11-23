<?php

namespace App\Http\Controllers;

use App\Models\JadwalAktivitas;
use App\Models\TindakLanjut;
use Illuminate\Http\Request;

class TindakLanjutController extends Controller
{
    /**
     * Tampilkan semua tindakan lanjutan dari menu sidebar
     */
    public function allIndex()
    {
        // Ambil semua jadwal aktivitas milik user (karyawan gedung)
        $jadwalList = JadwalAktivitas::with(['aktivitasPerawatan.asetGedung', 'tindakLanjuts'])
            ->orderBy('tanggal_jatuh_tempo', 'DESC')
            ->get();

        // Hitung summary stats dari semua tindakan lanjutan
        $summary = [
            'pending' => TindakLanjut::where('status', 'pending')->count(),
            'berjalan' => TindakLanjut::where('status', 'berjalan')->count(),
            'selesai' => TindakLanjut::where('status', 'selesai')->count(),
            'total' => TindakLanjut::count(),
        ];

        return view('karyawan.gedung.tindak-lanjut.all-index', compact('jadwalList', 'summary'));
    }

    /**
     * Tampilkan halaman tindakan lanjutan untuk aktivitas tertentu
     */
    public function index(JadwalAktivitas $jadwal)
    {
        $jadwal->load('aktivitasPerawatan.asetGedung', 'tindakLanjuts');
        
        $tindakLanjuts = $jadwal->tindakLanjuts()->get();
        $summary = [
            'pending' => $jadwal->tindakLanjuts()->where('status', 'pending')->count(),
            'berjalan' => $jadwal->tindakLanjuts()->where('status', 'berjalan')->count(),
            'selesai' => $jadwal->tindakLanjuts()->where('status', 'selesai')->count(),
        ];

        return view('karyawan.gedung.tindak-lanjut.index', compact('jadwal', 'tindakLanjuts', 'summary'));
    }

    /**
     * Simpan tindakan lanjutan baru
     */
    public function store(Request $request, JadwalAktivitas $jadwal)
    {
        $validated = $request->validate([
            'vendor' => 'required|string|max:255',
            'jenis_perbaikan' => 'required|string|max:255',
            'biaya' => 'nullable|numeric|min:0',
            'status' => 'required|in:pending,berjalan,selesai',
            'catatan' => 'nullable|string|max:1000',
        ]);

        $validated['jadwal_aktivitas_id'] = $jadwal->id;

        TindakLanjut::create($validated);

        return back()->with('success', '✓ Tindakan lanjutan berhasil ditambahkan!');
    }

    /**
     * Update status tindakan lanjutan
     */
    public function update(Request $request, JadwalAktivitas $jadwal, TindakLanjut $tindakLanjut)
    {
        // Validasi bahwa tindakLanjut milik jadwal ini
        if ($tindakLanjut->jadwal_aktivitas_id !== $jadwal->id) {
            return back()->with('error', 'Data tidak valid');
        }

        $validated = $request->validate([
            'vendor' => 'required|string|max:255',
            'jenis_perbaikan' => 'required|string|max:255',
            'biaya' => 'nullable|numeric|min:0',
            'status' => 'required|in:pending,berjalan,selesai',
            'catatan' => 'nullable|string|max:1000',
        ]);

        $tindakLanjut->update($validated);

        return back()->with('success', '✓ Tindakan lanjutan berhasil diperbarui!');
    }

    /**
     * Hapus tindakan lanjutan
     */
    public function destroy(JadwalAktivitas $jadwal, TindakLanjut $tindakLanjut)
    {
        // Validasi bahwa tindakLanjut milik jadwal ini
        if ($tindakLanjut->jadwal_aktivitas_id !== $jadwal->id) {
            return back()->with('error', 'Data tidak valid');
        }

        $tindakLanjut->delete();

        return back()->with('success', '✓ Tindakan lanjutan berhasil dihapus!');
    }

    /**
     * Tampilkan form edit untuk tindakan lanjutan (API/AJAX)
     */
    public function edit(JadwalAktivitas $jadwal, TindakLanjut $tindakLanjut)
    {
        if ($tindakLanjut->jadwal_aktivitas_id !== $jadwal->id) {
            return response()->json(['error' => 'Data tidak valid'], 404);
        }

        return response()->json($tindakLanjut);
    }
}