@extends('karyawan.gedung.layouts.app')

@section('title', 'Daftar Aktivitas Perawatan')

@section('content')
<div class="w-full">
    <!-- Page Header -->
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-slate-900">Daftar Aktivitas Perawatan</h1>
        <p class="text-slate-500 mt-1">Input data teknis untuk setiap aktivitas perawatan</p>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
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

        <div class="bg-white border border-slate-200 rounded-lg p-4 shadow-sm">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                </div>
                <div>
                    <p class="text-xs text-slate-500 uppercase tracking-wider font-semibold">Proses</p>
                    <p class="text-2xl font-bold text-slate-900">{{ $summary['proses'] }}</p>
                </div>
            </div>
        </div>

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

    <!-- Aktivitas List -->
    <div class="bg-white rounded-lg border border-slate-200 shadow-sm">
        <div class="p-6 border-b border-slate-200">
            <h2 class="text-lg font-bold text-slate-900">Semua Aktivitas</h2>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-slate-50 border-b border-slate-200">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">
                            <input type="checkbox" id="selectAll" class="w-4 h-4 text-green-600 rounded focus:ring-green-500" title="Select All">
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Aktivitas</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Aset</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Periode</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Jadwal</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Jatuh Tempo</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Progress</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse($jadwals as $jadwal)
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    @if($jadwal->status === 'pending')
                                        <input 
                                            type="checkbox" 
                                            class="status-checkbox w-5 h-5 text-green-600 rounded focus:ring-green-500 cursor-pointer" 
                                            data-jadwal-id="{{ $jadwal->id }}"
                                            title="Klik untuk mulai mengerjakan"
                                        >
                                    @elseif($jadwal->status === 'proses')
                                        <div class="flex items-center justify-center w-5 h-5 bg-blue-100 rounded">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                            </svg>
                                        </div>
                                    @else
                                        <div class="flex items-center justify-center w-5 h-5 bg-green-100 rounded">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                            </svg>
                                        </div>
                                    @endif
                                </div>
                            </td>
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
                                <p class="text-sm text-slate-600">{{ $jadwal->aktivitasPerawatan->periode }}</p>
                            </td>
                            <td class="px-6 py-4">
                                <p class="text-sm text-slate-600">{{ $jadwal->tanggal_jadwal->format('d M Y') }}</p>
                            </td>
                            <td class="px-6 py-4">
                                <p class="text-sm {{ $jadwal->isOverdue() ? 'text-red-600 font-semibold' : ($jadwal->isNearDueDate() ? 'text-yellow-600 font-semibold' : 'text-slate-600') }}">
                                    {{ $jadwal->tanggal_jatuh_tempo->format('d M Y') }}
                                </p>
                                <p class="text-xs text-slate-500">{{ $jadwal->tanggal_jatuh_tempo->diffForHumans() }}</p>
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-block px-3 py-1 text-xs font-bold rounded-full
                                    @if($jadwal->status === 'pending') bg-gray-100 text-gray-800 @endif
                                    @if($jadwal->status === 'proses') bg-blue-100 text-blue-800 @endif
                                    @if($jadwal->status === 'selesai') bg-green-100 text-green-800 @endif">
                                    {{ ucfirst($jadwal->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <div class="flex-1 bg-slate-200 rounded-full h-2 overflow-hidden">
                                        <div class="bg-green-600 h-2 transition-all duration-300" style="width: {{ $jadwal->persentase_selesai }}%"></div>
                                    </div>
                                    <span class="text-xs font-semibold text-slate-600">{{ $jadwal->persentase_selesai }}%</span>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <a href="{{ route('karyawan.gedung.aktivitas.show', $jadwal->id) }}" class="inline-flex items-center gap-1 px-3 py-1.5 bg-green-600 text-white rounded-lg text-xs font-semibold hover:bg-green-700 transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                    Input
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-6 py-8 text-center text-slate-500">
                                Tidak ada aktivitas yang perlu dikerjakan
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($jadwals->hasPages())
            <div class="p-4 border-t border-slate-200">
                {{ $jadwals->links() }}
            </div>
        @endif
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Handle checkbox click
    const checkboxes = document.querySelectorAll('.status-checkbox');
    
    checkboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            if (this.checked) {
                const jadwalId = this.dataset.jadwalId;
                
                // Show loading state
                this.disabled = true;
                const row = this.closest('tr');
                row.style.opacity = '0.6';
                
                // Send AJAX request
                fetch(`/karyawan/gedung/aktivitas/${jadwalId}/start`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Show success message
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: 'Status berubah menjadi "Sedang Proses"',
                            timer: 2000,
                            showConfirmButton: false
                        });
                        
                        // Reload page after 1 second
                        setTimeout(() => {
                            window.location.reload();
                        }, 1000);
                    } else {
                        throw new Error(data.message || 'Gagal mengubah status');
                    }
                })
                .catch(error => {
                    // Show error message
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal!',
                        text: error.message || 'Terjadi kesalahan saat mengubah status'
                    });
                    
                    // Reset checkbox
                    this.checked = false;
                    this.disabled = false;
                    row.style.opacity = '1';
                });
            }
        });
    });
});
</script>
@endsection
