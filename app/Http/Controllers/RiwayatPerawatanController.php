<?php

namespace App\Http\Controllers;

use App\Models\JadwalAktivitas;
use App\Models\TindakLanjut;
use Illuminate\Http\Request;
use PDF;

class RiwayatPerawatanController extends Controller
{
    /**
     * Tampilkan halaman riwayat perawatan
     */
    public function index()
    {
        // Ambil semua jadwal aktivitas (history lengkap)
        $riwayat = JadwalAktivitas::with(['aktivitasPerawatan.asetGedung', 'tindakLanjuts'])
            ->orderBy('tanggal_jadwal', 'DESC')
            ->paginate(20);

        // Hitung summary stats
        $summary = [
            'total' => JadwalAktivitas::count(),
            'selesai' => JadwalAktivitas::where('status', 'selesai')->count(),
            'proses' => JadwalAktivitas::where('status', 'proses')->count(),
            'pending' => JadwalAktivitas::where('status', 'pending')->count(),
        ];

        return view('karyawan.gedung.riwayat-perawatan.index', compact('riwayat', 'summary'));
    }

    /**
     * Simpan checklist/item baru ke riwayat
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'jadwal_id' => 'required|exists:jadwal_aktivitas,id',
            'jenis' => 'required|string|in:perawatan_rutin,perbaikan,sparepart',
            'deskripsi' => 'nullable|string|max:500',
            'vendor' => 'nullable|string|max:255',
            'sparepart' => 'nullable|string|max:255',
            'biaya' => 'nullable|numeric|min:0',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
            'status' => 'required|in:pending,selesai',
        ]);

        // Handle foto upload
        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('riwayat', 'public');
        }

        // Simpan sebagai tindak lanjut (reuse model existing)
        $jadwal = JadwalAktivitas::findOrFail($validated['jadwal_id']);
        
        TindakLanjut::create([
            'jadwal_aktivitas_id' => $jadwal->id,
            'vendor' => $validated['vendor'] ?? 'N/A',
            'jenis_perbaikan' => $validated['jenis'] . ' - ' . ($validated['deskripsi'] ?? ''),
            'biaya' => $validated['biaya'] ?? 0,
            'status' => $validated['status'] === 'selesai' ? 'selesai' : 'pending',
            'catatan' => json_encode([
                'jenis' => $validated['jenis'],
                'sparepart' => $validated['sparepart'] ?? null,
                'foto' => $validated['foto'] ?? null,
            ]),
        ]);

        return back()->with('success', '✓ Item riwayat berhasil ditambahkan!');
    }

    /**
     * Update status checklist
     */
    public function update(Request $request, TindakLanjut $tindakLanjut)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,berjalan,selesai',
        ]);

        $tindakLanjut->update($validated);

        return back()->with('success', '✓ Status berhasil diperbarui!');
    }

    /**
     * Hapus item dari riwayat
     */
    public function destroy(TindakLanjut $tindakLanjut)
    {
        $tindakLanjut->delete();

        return back()->with('success', '✓ Item riwayat berhasil dihapus!');
    }

    /**
     * Export riwayat perawatan ke PDF
     */
    public function exportPDF()
    {
        // Ambil semua riwayat
        $riwayat = JadwalAktivitas::with(['aktivitasPerawatan.asetGedung', 'tindakLanjuts'])
            ->orderBy('tanggal_jadwal', 'DESC')
            ->get();

        // Hitung summary
        $summary = [
            'total' => $riwayat->count(),
            'selesai' => $riwayat->where('status', 'selesai')->count(),
            'proses' => $riwayat->where('status', 'proses')->count(),
            'pending' => $riwayat->where('status', 'pending')->count(),
        ];

        // Generate PDF
        $pdf = PDF::loadView('karyawan.gedung.riwayat-perawatan.pdf', compact('riwayat', 'summary'));
        
        return $pdf->download('Riwayat-Perawatan-' . date('Y-m-d') . '.pdf');
    }
}
