@extends('karyawan.gedung.layouts.app')

@section('title', 'Tindakan Lanjutan')

@section('content')
<div class="w-full">
    <!-- Page Header -->
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-slate-900">Tindakan Lanjutan</h1>
        <p class="text-slate-500 mt-1">Kelola semua tindakan lanjutan perbaikan dari aktivitas perawatan</p>
    </div>

    @if(session('success'))
        <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg">
            <p class="text-green-700 font-semibold">{{ session('success') }}</p>
        </div>
    @endif

    @if(session('error'))
        <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg">
            <p class="text-red-700 font-semibold">{{ session('error') }}</p>
        </div>
    @endif

    <!-- Summary Cards (3 columns like Input Perawatan) -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
        <!-- Pending -->
        <div class="bg-white border border-slate-200 rounded-lg p-4 shadow-sm">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-yellow-100 rounded-lg flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-yellow-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div>
                    <p class="text-xs text-slate-500 uppercase tracking-wider font-semibold">Pending</p>
                    <p class="text-2xl font-bold text-slate-900">{{ $summary['pending'] }}</p>
                </div>
            </div>
        </div>

        <!-- Berjalan -->
        <div class="bg-white border border-slate-200 rounded-lg p-4 shadow-sm">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                </div>
                <div>
                    <p class="text-xs text-slate-500 uppercase tracking-wider font-semibold">Berjalan</p>
                    <p class="text-2xl font-bold text-slate-900">{{ $summary['berjalan'] }}</p>
                </div>
            </div>
        </div>

        <!-- Selesai -->
        <div class="bg-white border border-slate-200 rounded-lg p-4 shadow-sm">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div>
                    <p class="text-xs text-slate-500 uppercase tracking-wider font-semibold">Selesai</p>
                    <p class="text-2xl font-bold text-slate-900">{{ $summary['selesai'] }}</p>
                </div>
            </div>
        </div>
    </div>

    @if($jadwalList->count() > 0)
    <!-- Form Tambah Tindakan Lanjutan - Horizontal -->
    <div class="bg-white rounded-lg border border-slate-200 shadow-sm p-6 mb-6">
        <h2 class="text-lg font-bold text-slate-900 mb-4">Tambah Tindakan Lanjutan</h2>
        
        <form id="addTindakForm" method="POST" class="space-y-4">
            @csrf
            
            <!-- Row 1: Vendor, Jenis Perbaikan, Biaya -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label for="vendor" class="block text-sm font-semibold text-slate-700 mb-2">
                        Vendor <span class="text-red-600">*</span>
                    </label>
                    <input type="text" id="vendor" name="vendor" placeholder="Nama vendor/kontraktor" required class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-green-500" autocomplete="off" list="vendorList">
                    <datalist id="vendorList">
                        <option>PT Maju Jaya Teknik</option>
                        <option>CV Servis Elektrik</option>
                        <option>PT Solusi Teknik Sejahtera</option>
                        <option>CV Terpercaya Maintenance</option>
                        <option>PT Purna Jual Berkualitas</option>
                    </datalist>
                </div>

                <div>
                    <label for="jenis_perbaikan" class="block text-sm font-semibold text-slate-700 mb-2">
                        Jenis Perbaikan <span class="text-red-600">*</span>
                    </label>
                    <input type="text" id="jenis_perbaikan" name="jenis_perbaikan" placeholder="Ganti filter, Perbaikan kulkas, dll" required class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-green-500" autocomplete="off" list="jenisList">
                    <datalist id="jenisList">
                        <option>Ganti Filter AC</option>
                        <option>Servis Kulkas</option>
                        <option>Perbaikan Lampu</option>
                        <option>Pembersihan Saluran Air</option>
                        <option>Ganti Belt Mesin</option>
                        <option>Servis Kompresor</option>
                        <option>Perbaikan Electrical</option>
                    </datalist>
                </div>

                <div>
                    <label for="biaya" class="block text-sm font-semibold text-slate-700 mb-2">
                        Biaya
                    </label>
                    <div class="relative">
                        <span class="absolute left-3 top-2 text-slate-500 text-sm font-semibold">Rp</span>
                        <input type="number" id="biaya" name="biaya" placeholder="0" step="0.01" min="0" class="w-full pl-9 pr-3 py-2 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
                    </div>
                </div>
            </div>

            <!-- Row 2: Status, Catatan -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="status" class="block text-sm font-semibold text-slate-700 mb-2">
                        Status <span class="text-red-600">*</span>
                    </label>
                    <select id="status" name="status" required class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
                        <option value="pending">Pending</option>
                        <option value="berjalan">Berjalan</option>
                        <option value="selesai">Selesai</option>
                    </select>
                </div>

                <div>
                    <label for="catatan" class="block text-sm font-semibold text-slate-700 mb-2">
                        Catatan
                    </label>
                    <input type="text" id="catatan" name="catatan" placeholder="Catatan tambahan" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
                </div>
            </div>

            <!-- Submit Button -->
            <div class="flex gap-3 pt-2">
                <button type="submit" class="px-6 py-2 bg-green-600 text-white rounded-lg font-semibold text-sm hover:bg-green-700 transition-colors">
                    ✓ Simpan
                </button>
            </div>
        </form>
    </div>
    @else
    <!-- No Data Message -->
    <div class="bg-white rounded-lg border border-slate-200 shadow-sm p-12 text-center mb-6">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-16 h-16 text-slate-300 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <p class="text-slate-500 font-semibold mb-2">Belum Ada Aktivitas</p>
        <p class="text-sm text-slate-400">Kunjungi halaman <strong>Input Perawatan</strong> untuk membuat aktivitas terlebih dahulu sebelum menambah tindakan lanjutan.</p>
    </div>
    @endif

    <!-- Tindakan List - Table Format -->
    <div class="bg-white rounded-lg border border-slate-200 shadow-sm">
        <div class="p-6 border-b border-slate-200">
            <h2 class="text-lg font-bold text-slate-900">Semua Tindakan Lanjutan</h2>
        </div>
        
        @if($jadwalList->count() > 0 && $jadwalList->some(fn($j) => $j->tindakLanjuts()->exists()))
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-slate-50 border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Aktivitas</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Aset</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Vendor</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Jenis Perbaikan</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Biaya</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @foreach($jadwalList as $jadwal)
                            @foreach($jadwal->tindakLanjuts()->orderBy('created_at', 'DESC')->get() as $item)
                                <tr class="hover:bg-slate-50 transition-colors">
                                    <td class="px-6 py-4">
                                        <p class="text-sm font-semibold text-slate-900">{{ $jadwal->aktivitasPerawatan->aktivitas_1 }}</p>
                                        @if($jadwal->aktivitasPerawatan->aktivitas_2)
                                            <p class="text-xs text-slate-500">{{ $jadwal->aktivitasPerawatan->aktivitas_2 }}</p>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">
                                        <p class="text-sm text-slate-600">{{ $jadwal->aktivitasPerawatan->asetGedung->nama_aset ?? 'N/A' }}</p>
                                        <p class="text-xs text-slate-500">{{ $jadwal->aktivitasPerawatan->asetGedung->lokasi_aset ?? '' }}</p>
                                    </td>
                                    <td class="px-6 py-4">
                                        <p class="text-sm text-slate-600">{{ $item->vendor }}</p>
                                    </td>
                                    <td class="px-6 py-4">
                                        <p class="text-sm text-slate-600">{{ $item->jenis_perbaikan }}</p>
                                    </td>
                                    <td class="px-6 py-4">
                                        @if($item->biaya)
                                            <p class="text-sm font-mono text-slate-600">Rp {{ number_format($item->biaya, 0, ',', '.') }}</p>
                                        @else
                                            <p class="text-sm text-slate-400">-</p>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="inline-block px-3 py-1 text-xs font-bold rounded-full
                                            @if($item->status === 'pending') bg-yellow-100 text-yellow-800 @endif
                                            @if($item->status === 'berjalan') bg-blue-100 text-blue-800 @endif
                                            @if($item->status === 'selesai') bg-green-100 text-green-800 @endif">
                                            {{ ucfirst($item->status) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <a href="{{ route('karyawan.gedung.aktivitas.show', $jadwal->id) }}" class="inline-flex items-center gap-1 px-3 py-1.5 bg-green-600 text-white rounded-lg text-xs font-semibold hover:bg-green-700 transition-colors">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                            Kelola
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="p-12 text-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-16 h-16 text-slate-300 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <p class="text-slate-500 font-semibold mb-2">Tidak ada tindakan lanjutan yang perlu dikerjakan</p>
                <p class="text-sm text-slate-400">Kunjungi halaman <strong>Input Perawatan</strong> untuk menambahkan tindakan lanjutan.</p>
            </div>
        @endif
    </div>
</div>

<script>
    // Form submission handling
    document.getElementById('addTindakForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        
        // Auto-use first jadwal from list
        const jadwalId = {{ $jadwalList->count() > 0 ? $jadwalList->first()->id : 'null' }};
        
        if (!jadwalId) {
            alert('Tidak ada aktivitas yang tersedia');
            return;
        }

        const formData = new FormData(this);
        const route = `/karyawan/gedung/tindak-lanjut/${jadwalId}`;
        
        try {
            const response = await fetch(route, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                }
            });

            const data = await response.json();
            
            if (response.ok) {
                alert('✅ Tindakan lanjutan berhasil ditambahkan!');
                this.reset();
                location.reload();
            } else {
                alert('❌ Error: ' + (data.message || 'Gagal menambahkan tindakan'));
                console.error(data);
            }
        } catch (error) {
            console.error('Error:', error);
            alert('❌ Error: ' + error.message);
        }
    });

    // Smooth page load
    document.addEventListener('DOMContentLoaded', function() {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
</script>
@endsection
