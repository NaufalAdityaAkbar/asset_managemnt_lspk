<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AsetGedung;
use App\Models\AktivitasPerawatan;
use App\Models\JadwalAktivitas;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class GedungController extends Controller
{
    public function dashboard()
    {
        // Get schedule status counts
        $scheduleStats = [
            'pending' => JadwalAktivitas::where('status', 'pending')->count(),
            'proses' => JadwalAktivitas::where('status', 'proses')->count(),
            'selesai' => JadwalAktivitas::where('status', 'selesai')->count(),
            'overdue' => JadwalAktivitas::where('status', '!=', 'selesai')
                ->where('tanggal_jatuh_tempo', '<', Carbon::now())
                ->count(),
            'near_due' => JadwalAktivitas::where('status', '!=', 'selesai')
                ->whereBetween('tanggal_jatuh_tempo', [
                    Carbon::now(),
                    Carbon::now()->addDays(3)
                ])
                ->count(),
        ];

        // Get buildings list
        $buildings = AsetGedung::distinct('lokasi_aset')
            ->select('lokasi_aset')
            ->get()
            ->map(function ($item) {
                return $item->lokasi_aset;
            });

        // Get total count statistics
        $totalBuildings = $buildings->count() ?: 1;
        $totalRuangan = AsetGedung::count();
        $totalFasilitas = AsetGedung::count();

        // Get recent activities (last 5)
        $recentActivities = JadwalAktivitas::with('aktivitasPerawatan.asetGedung')
            ->whereNotIn('status', ['selesai'])
            ->orderBy('tanggal_jatuh_tempo', 'asc')
            ->limit(5)
            ->get()
            ->map(function ($jadwal) {
                return [
                    'nama' => $jadwal->aktivitasPerawatan->aktivitas_1,
                    'deskripsi' => $jadwal->aktivitasPerawatan->asetGedung->nama_aset ?? 'N/A',
                    'waktu' => $jadwal->tanggal_jatuh_tempo->diffForHumans(),
                ];
            });

        // Get building list with status
        $buildingList = AsetGedung::distinct('lokasi_aset')
            ->select('lokasi_aset')
            ->get()
            ->map(function ($item) {
                $location = $item->lokasi_aset;
                $count = AsetGedung::where('lokasi_aset', $location)->count();
                
                // Check if any maintenance is in progress at this location
                $hasProses = AktivitasPerawatan::whereHas('asetGedung', function ($q) use ($location) {
                    $q->where('lokasi_aset', $location);
                })->whereHas('jadwalAktivitas', function ($q) {
                    $q->where('status', 'proses');
                })->exists();

                return [
                    'nama' => $location,
                    'alamat' => $location,
                    'jumlah_aset' => $count,
                    'status' => $hasProses ? 'Renovasi' : 'Aktif',
                    'status_color' => $hasProses ? 'amber' : 'green',
                ];
            })
            ->take(4);

        return view('admin.gedung.dashboard', compact('scheduleStats', 'totalBuildings', 'totalRuangan', 'totalFasilitas', 'buildingList', 'recentActivities'));
    }

    // Pendataan Aset
    public function indexAset(Request $request)
    {
        $query = AsetGedung::query();

        // Filter by location
        if ($request->filled('lokasi')) {
            $query->where('lokasi_aset', $request->lokasi);
        }

        // Filter by category
        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        $asets = $query->latest()->paginate(10)->withQueryString();
        
        // Get unique locations and categories for filter dropdowns
        $locations = AsetGedung::distinct()->pluck('lokasi_aset')->filter();
        $categories = ['A', 'B', 'C'];

        return view('admin.gedung.aset.index', compact('asets', 'locations', 'categories'));
    }

    public function createAset()
    {
        return view('admin.gedung.aset.create');
    }

    public function storeAset(Request $request)
    {
        $validated = $request->validate([
            'jenis_aset' => 'required|string|max:255',
            'lokasi_aset' => 'required|string|max:255',
            'nama_aset' => 'required|string|max:255',
            'kategori' => 'required|in:A,B,C',
            'merk' => 'nullable|string|max:255',
            'nomor_seri' => 'nullable|string|max:255',
            'kode_bmn' => 'required|string|max:255|unique:aset_gedungs,kode_bmn',
            'area_penempatan' => 'required|string|max:255',
            'tahun_pemasangan' => 'nullable|integer|min:1900|max:' . date('Y'),
            'manual_book' => 'nullable|file|mimes:pdf|max:10240',
            'foto_aset' => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
        ]);

        // Auto-generate serial number if not provided
        if (empty($validated['nomor_seri'])) {
            $validated['nomor_seri'] = AsetGedung::generateSerialNumber();
        }

        // Handle file uploads
        if ($request->hasFile('manual_book')) {
            $validated['manual_book'] = $request->file('manual_book')->store('manual-books', 'public');
        }

        if ($request->hasFile('foto_aset')) {
            $validated['foto_aset'] = $request->file('foto_aset')->store('foto-aset', 'public');
        }

        AsetGedung::create($validated);

        return redirect()->route('gedung.aset.index')->with('success', 'Aset berhasil ditambahkan.');
    }

    public function editAset(AsetGedung $aset)
    {
        return view('admin.gedung.aset.edit', compact('aset'));
    }

    public function updateAset(Request $request, AsetGedung $aset)
    {
        $validated = $request->validate([
            'jenis_aset' => 'required|string|max:255',
            'lokasi_aset' => 'required|string|max:255',
            'nama_aset' => 'required|string|max:255',
            'kategori' => 'required|in:A,B,C',
            'merk' => 'nullable|string|max:255',
            'nomor_seri' => 'nullable|string|max:255',
            'kode_bmn' => 'required|string|max:255|unique:aset_gedungs,kode_bmn,' . $aset->id,
            'area_penempatan' => 'required|string|max:255',
            'tahun_pemasangan' => 'nullable|integer|min:1900|max:' . date('Y'),
            'manual_book' => 'nullable|file|mimes:pdf|max:10240',
            'foto_aset' => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
        ]);

        // Handle file uploads
        if ($request->hasFile('manual_book')) {
            // Delete old file
            if ($aset->manual_book) {
                Storage::disk('public')->delete($aset->manual_book);
            }
            $validated['manual_book'] = $request->file('manual_book')->store('manual-books', 'public');
        }

        if ($request->hasFile('foto_aset')) {
            // Delete old file
            if ($aset->foto_aset) {
                Storage::disk('public')->delete($aset->foto_aset);
            }
            $validated['foto_aset'] = $request->file('foto_aset')->store('foto-aset', 'public');
        }

        $aset->update($validated);

        return redirect()->route('gedung.aset.index')->with('success', 'Aset berhasil diperbarui.');
    }

    public function destroyAset(AsetGedung $aset)
    {
        // Delete files
        if ($aset->manual_book) {
            Storage::disk('public')->delete($aset->manual_book);
        }
        if ($aset->foto_aset) {
            Storage::disk('public')->delete($aset->foto_aset);
        }

        $aset->delete();

        return redirect()->route('gedung.aset.index')->with('success', 'Aset berhasil dihapus.');
    }

    // Aktivitas Perawatan
    public function indexPerawatan()
    {
        $perawatans = AktivitasPerawatan::with('asetGedung')->latest()->paginate(10);
        return view('admin.gedung.perawatan.index', compact('perawatans'));
    }

    public function createPerawatan()
    {
        $asets = AsetGedung::all();
        return view('admin.gedung.perawatan.create', compact('asets'));
    }

    public function storePerawatan(Request $request)
    {
        $validated = $request->validate([
            'aset_gedung_id' => 'required|exists:aset_gedungs,id',
            'aktivitas_1' => 'required|string|max:255',
            'aktivitas_2' => 'nullable|string|max:255',
            'periode' => 'required|string|max:255',
            'tanggal_mulai' => 'required|date',
        ]);

        AktivitasPerawatan::create($validated);

        return redirect()->route('gedung.perawatan.index')->with('success', 'Aktivitas perawatan berhasil ditambahkan.');
    }

    public function editPerawatan(AktivitasPerawatan $perawatan)
    {
        $asets = AsetGedung::all();
        return view('admin.gedung.perawatan.edit', compact('perawatan', 'asets'));
    }

    public function updatePerawatan(Request $request, AktivitasPerawatan $perawatan)
    {
        $validated = $request->validate([
            'aset_gedung_id' => 'required|exists:aset_gedungs,id',
            'aktivitas_1' => 'required|string|max:255',
            'aktivitas_2' => 'nullable|string|max:255',
            'periode' => 'required|string|max:255',
            'tanggal_mulai' => 'required|date',
        ]);

        $perawatan->update($validated);

        return redirect()->route('gedung.perawatan.index')->with('success', 'Aktivitas perawatan berhasil diperbarui.');
    }

    public function destroyPerawatan(AktivitasPerawatan $perawatan)
    {
        $perawatan->delete();

        return redirect()->route('gedung.perawatan.index')->with('success', 'Aktivitas perawatan berhasil dihapus.');
    }

    // Jadwal Aktivitas (Admin CRUD)
    public function indexJadwal(Request $request)
    {
        $query = JadwalAktivitas::with('aktivitasPerawatan.asetGedung');

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by activity
        if ($request->filled('aktivitas')) {
            $query->whereHas('aktivitasPerawatan', function ($q) {
                $q->where('aktivitas_1', 'like', '%' . request('aktivitas') . '%');
            });
        }

        $jadwals = $query->latest()->paginate(10)->withQueryString();
        
        return view('admin.gedung.jadwal.index', compact('jadwals'));
    }

    public function createJadwal()
    {
        $perawatans = AktivitasPerawatan::with('asetGedung')->get();
        return view('admin.gedung.jadwal.create', compact('perawatans'));
    }

    public function storeJadwal(Request $request)
    {
        $validated = $request->validate([
            'aktivitas_perawatan_id' => 'required|exists:aktivitas_perawatans,id',
            'tanggal_jadwal' => 'required|date|after:today',
            'tanggal_jatuh_tempo' => 'required|date|after:tanggal_jadwal',
            'status' => 'required|in:pending,proses,selesai',
            'catatan' => 'nullable|string',
        ]);

        JadwalAktivitas::create($validated);

        return redirect()->route('gedung.jadwal.index')->with('success', 'Jadwal aktivitas berhasil ditambahkan.');
    }

    public function editJadwal(JadwalAktivitas $jadwal)
    {
        $perawatans = AktivitasPerawatan::with('asetGedung')->get();
        return view('admin.gedung.jadwal.edit', compact('jadwal', 'perawatans'));
    }

    public function updateJadwal(Request $request, JadwalAktivitas $jadwal)
    {
        $validated = $request->validate([
            'aktivitas_perawatan_id' => 'required|exists:aktivitas_perawatans,id',
            'tanggal_jadwal' => 'required|date',
            'tanggal_jatuh_tempo' => 'required|date|after:tanggal_jadwal',
            'status' => 'required|in:pending,proses,selesai',
            'catatan' => 'nullable|string',
        ]);

        $jadwal->update($validated);

        return redirect()->route('gedung.jadwal.index')->with('success', 'Jadwal aktivitas berhasil diperbarui.');
    }

    public function destroyJadwal(JadwalAktivitas $jadwal)
    {
        $jadwal->delete();

        return redirect()->route('gedung.jadwal.index')->with('success', 'Jadwal aktivitas berhasil dihapus.');
    }
}
