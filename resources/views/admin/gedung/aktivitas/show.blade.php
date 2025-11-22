@extends('admin.gedung.layouts.app')

@section('title', 'Detail Jadwal Aktivitas')

@section('content')
<div class="w-full">
    <!-- Page Header -->
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-slate-900">Detail Jadwal Aktivitas</h1>
            <p class="text-slate-500 mt-1">Kelola dan pantau detail jadwal perawatan</p>
        </div>
        <a href="{{ route('gedung.aktivitas.index') }}" class="px-4 py-2 bg-slate-200 text-slate-700 rounded-lg text-sm font-semibold hover:bg-slate-300 transition-colors">
            Kembali
        </a>
    </div>

    <!-- Main Content -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Left Column - Activity Info & Schedule -->
        <div class="space-y-6">
            <!-- Activity Details Card -->
            <div class="bg-white rounded-lg border border-slate-200 shadow-sm p-6">
                <h2 class="text-lg font-bold text-slate-900 mb-4">Informasi Aktivitas</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <p class="text-xs text-slate-500 uppercase tracking-wider font-semibold mb-2">Aktivitas Utama</p>
                        <p class="text-lg font-semibold text-slate-900">{{ $jadwal->aktivitasPerawatan->aktivitas_1 }}</p>
                    </div>
                    @if($jadwal->aktivitasPerawatan->aktivitas_2)
                        <div>
                            <p class="text-xs text-slate-500 uppercase tracking-wider font-semibold mb-2">Aktivitas Pendamping</p>
                            <p class="text-lg font-semibold text-slate-900">{{ $jadwal->aktivitasPerawatan->aktivitas_2 }}</p>
                        </div>
                    @endif
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <p class="text-xs text-slate-500 uppercase tracking-wider font-semibold mb-2">Nama Aset</p>
                        <p class="text-base font-semibold text-slate-900">{{ $jadwal->aktivitasPerawatan->asetGedung->nama_aset ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-500 uppercase tracking-wider font-semibold mb-2">Periode</p>
                        <p class="text-base font-semibold text-slate-900">{{ $jadwal->aktivitasPerawatan->periode }}</p>
                    </div>
                </div>
            </div>

            <!-- Schedule Details -->
            <div class="bg-white rounded-lg border border-slate-200 shadow-sm p-6">
                <h2 class="text-lg font-bold text-slate-900 mb-4">Jadwal Perawatan</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div class="p-4 bg-blue-50 rounded-lg border border-blue-200">
                        <p class="text-xs text-blue-600 uppercase tracking-wider font-semibold mb-2">Tanggal Jadwal</p>
                        <p class="text-xl font-bold text-blue-900">{{ $jadwal->tanggal_jadwal->format('d M Y') }}</p>
                        <p class="text-xs text-blue-600 mt-2">{{ $jadwal->tanggal_jadwal->format('l') }}</p>
                    </div>
                    <div class="p-4 {{ $jadwal->isOverdue() ? 'bg-red-50 border border-red-200' : ($jadwal->isNearDueDate() ? 'bg-yellow-50 border border-yellow-200' : 'bg-green-50 border border-green-200') }} rounded-lg">
                        <p class="text-xs {{ $jadwal->isOverdue() ? 'text-red-600' : ($jadwal->isNearDueDate() ? 'text-yellow-600' : 'text-green-600') }} uppercase tracking-wider font-semibold mb-2">Jatuh Tempo</p>
                        <p class="text-xl font-bold {{ $jadwal->isOverdue() ? 'text-red-900' : ($jadwal->isNearDueDate() ? 'text-yellow-900' : 'text-green-900') }}">{{ $jadwal->tanggal_jatuh_tempo->format('d M Y') }}</p>
                        <p class="text-xs {{ $jadwal->isOverdue() ? 'text-red-600' : ($jadwal->isNearDueDate() ? 'text-yellow-600' : 'text-green-600') }} mt-2">
                            @if($jadwal->isOverdue())
                                Terlewat {{ $jadwal->tanggal_jatuh_tempo->diffForHumans() }}
                            @elseif($jadwal->isNearDueDate())
                                Mendekati {{ $jadwal->tanggal_jatuh_tempo->diffForHumans() }}
                            @else
                                {{ $jadwal->tanggal_jatuh_tempo->diffForHumans() }}
                            @endif
                        </p>
                    </div>
                </div>

                @if($jadwal->tanggal_selesai)
                    <div class="p-4 bg-green-50 rounded-lg border border-green-200">
                        <p class="text-xs text-green-600 uppercase tracking-wider font-semibold mb-2">Tanggal Selesai</p>
                        <p class="text-lg font-bold text-green-900">{{ $jadwal->tanggal_selesai->format('d M Y H:i') }}</p>
                    </div>
                @endif
            </div>

            <!-- Status & Progress Card -->
            <div class="bg-white rounded-lg border border-slate-200 shadow-sm p-6">
                <h2 class="text-lg font-bold text-slate-900 mb-4">Status & Progress</h2>
                
                <div class="mb-6">
                    <p class="text-xs text-slate-500 uppercase tracking-wider font-semibold mb-2">Status Pekerjaan</p>
                    <span class="inline-block px-4 py-2 text-sm font-bold rounded-full
                        @if($jadwal->status === 'pending') bg-gray-100 text-gray-800 @endif
                        @if($jadwal->status === 'proses') bg-blue-100 text-blue-800 @endif
                        @if($jadwal->status === 'selesai') bg-green-100 text-green-800 @endif">
                        {{ ucfirst($jadwal->status) }}
                    </span>
                </div>

                <div class="mb-6">
                    <div class="flex justify-between items-center mb-2">
                        <span class="text-sm font-semibold text-slate-600">Kemajuan</span>
                        <span class="text-sm font-bold text-blue-600">{{ $jadwal->persentase_selesai }}%</span>
                    </div>
                    <div class="w-full bg-slate-200 rounded-full h-3 overflow-hidden">
                        <div class="bg-blue-600 h-3 transition-all duration-300" style="width: {{ $jadwal->persentase_selesai }}%"></div>
                    </div>
                </div>

                <div class="p-4 bg-blue-50 rounded-lg border border-blue-200">
                    <p class="text-sm text-blue-700 font-semibold">ℹ️ Mode Laporan</p>
                    <p class="text-xs text-blue-600 mt-2">Admin hanya dapat melihat laporan. Input data dilakukan oleh karyawan lapangan.</p>
                </div>

                @if($jadwal->status === 'selesai' && $jadwal->tanggal_selesai)
                    <div class="mt-4 p-4 bg-green-50 rounded-lg border border-green-200">
                        <p class="text-sm text-green-700 font-semibold">✓ Aktivitas Selesai</p>
                        <p class="text-xs text-green-600 mt-2">Selesai pada: {{ $jadwal->tanggal_selesai->format('d M Y H:i') }}</p>
                    </div>
                @endif
            </div>

            <!-- Notes Section -->
            <div class="bg-white rounded-lg border border-slate-200 shadow-sm p-6">
                <h2 class="text-lg font-bold text-slate-900 mb-4">Catatan</h2>
                <p class="text-slate-600">{{ $jadwal->catatan ?? 'Belum ada catatan' }}</p>
            </div>
        </div>

        <!-- Right Column - Technical Data (LARGER) -->
        <div class="space-y-6">
            <!-- Technical Data Section (READ-ONLY) -->
            <div class="bg-white rounded-lg border border-slate-200 shadow-sm p-6">
                <h2 class="text-xl font-bold text-slate-900 mb-6">📋 Data Teknis Perawatan</h2>
                
                <!-- Catatan Teknis -->
                <div class="mb-6">
                    <p class="text-sm text-slate-500 uppercase tracking-wider font-semibold mb-3">Catatan Teknis</p>
                    <div class="p-4 bg-slate-50 rounded-lg border border-slate-200">
                        <p class="text-base text-slate-700 leading-relaxed">{{ $jadwal->catatan_teknis ?? 'Belum ada catatan teknis' }}</p>
                    </div>
                </div>

                <!-- Photo Before -->
                <div class="mb-6">
                    <p class="text-sm text-slate-500 uppercase tracking-wider font-semibold mb-3">📸 Photo Before (Sebelum Perawatan)</p>
                    @if($jadwal->photo_before)
                        <div class="relative group">
                            <img src="{{ asset('storage/' . $jadwal->photo_before) }}" alt="Photo Before" class="w-full h-auto rounded-lg border-2 border-slate-200 shadow-md hover:shadow-xl transition-shadow cursor-pointer">
                            <a href="{{ asset('storage/' . $jadwal->photo_before) }}" target="_blank" class="absolute top-2 right-2 bg-white/90 hover:bg-white px-3 py-1 rounded-lg text-xs font-semibold text-slate-700 opacity-0 group-hover:opacity-100 transition-opacity">
                                🔍 Lihat Full
                            </a>
                        </div>
                    @else
                        <div class="p-8 bg-slate-50 rounded-lg border-2 border-dashed border-slate-300 text-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 mx-auto text-slate-400 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <p class="text-sm text-slate-400 italic">Belum ada photo</p>
                        </div>
                    @endif
                </div>

                <!-- Photo After -->
                <div class="mb-6">
                    <p class="text-sm text-slate-500 uppercase tracking-wider font-semibold mb-3">📸 Photo After (Sesudah Perawatan)</p>
                    @if($jadwal->photo_after)
                        <div class="relative group">
                            <img src="{{ asset('storage/' . $jadwal->photo_after) }}" alt="Photo After" class="w-full h-auto rounded-lg border-2 border-slate-200 shadow-md hover:shadow-xl transition-shadow cursor-pointer">
                            <a href="{{ asset('storage/' . $jadwal->photo_after) }}" target="_blank" class="absolute top-2 right-2 bg-white/90 hover:bg-white px-3 py-1 rounded-lg text-xs font-semibold text-slate-700 opacity-0 group-hover:opacity-100 transition-opacity">
                                🔍 Lihat Full
                            </a>
                        </div>
                    @else
                        <div class="p-8 bg-slate-50 rounded-lg border-2 border-dashed border-slate-300 text-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 mx-auto text-slate-400 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <p class="text-sm text-slate-400 italic">Belum ada photo</p>
                        </div>
                    @endif
                </div>

                <!-- Keterangan Sparepart -->
                <div class="mb-6">
                    <p class="text-sm text-slate-500 uppercase tracking-wider font-semibold mb-3">🔧 Keterangan Sparepart</p>
                    <div class="p-4 bg-slate-50 rounded-lg border border-slate-200">
                        <p class="text-base text-slate-700 leading-relaxed">{{ $jadwal->keterangan_sparepart ?? 'Belum ada keterangan sparepart' }}</p>
                    </div>
                </div>

                <!-- Approval Status -->
                <div class="pt-6 border-t border-slate-200">
                    <p class="text-sm text-slate-500 uppercase tracking-wider font-semibold mb-3">Status Approval</p>
                    
                    @if($jadwal->approval_status === 'pending')
                        <span class="inline-block px-4 py-2 text-sm font-bold rounded-full bg-yellow-100 text-yellow-800">
                            ⏳ Menunggu Review
                        </span>
                    @elseif($jadwal->approval_status === 'approved')
                        <div class="p-4 bg-green-50 rounded-lg border border-green-200">
                            <p class="text-sm text-green-700 font-semibold">✓ Approved</p>
                            @if($jadwal->approved_at)
                                <p class="text-xs text-green-600 mt-1">Pada: {{ $jadwal->approved_at->format('d M Y H:i') }}</p>
                            @endif
                        </div>
                    @elseif($jadwal->approval_status === 'rejected')
                        <div class="p-4 bg-red-50 rounded-lg border border-red-200">
                            <p class="text-sm text-red-700 font-semibold">✗ Rejected</p>
                            @if($jadwal->rejection_reason)
                                <p class="text-xs text-red-600 mt-2"><strong>Alasan:</strong> {{ $jadwal->rejection_reason }}</p>
                            @endif
                        </div>
                    @endif

                    <!-- Approve/Reject Buttons -->
                    @if($jadwal->catatan_teknis && $jadwal->approval_status === 'pending')
                        <div class="mt-4 space-y-3">
                            <!-- Approve Button -->
                            <form method="POST" action="{{ route('gedung.aktivitas.approve', $jadwal->id) }}" class="inline-block w-full">
                                @csrf
                                <button 
                                    type="submit" 
                                    onclick="return confirm('Approve data teknis ini?')"
                                    class="w-full px-4 py-3 bg-green-600 text-white rounded-lg font-semibold hover:bg-green-700 transition-colors flex items-center justify-center gap-2"
                                >
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    Approve Data Teknis
                                </button>
                            </form>

                            <!-- Reject Button with Modal -->
                            <button 
                                type="button"
                                onclick="document.getElementById('rejectModal').classList.remove('hidden')"
                                class="w-full px-4 py-3 bg-red-600 text-white rounded-lg font-semibold hover:bg-red-700 transition-colors flex items-center justify-center gap-2"
                            >
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Reject & Minta Input Ulang
                            </button>
                        </div>
                    @elseif(!$jadwal->catatan_teknis)
                        <div class="mt-4 p-3 bg-gray-50 rounded-lg border border-gray-200">
                            <p class="text-sm text-gray-600">⏳ Menunggu karyawan melengkapi data teknis</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Reject Modal -->
<div id="rejectModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-lg shadow-xl max-w-md w-full p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-bold text-slate-900">Reject Data Teknis</h3>
            <button 
                type="button"
                onclick="document.getElementById('rejectModal').classList.add('hidden')"
                class="text-slate-400 hover:text-slate-600"
            >
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <form method="POST" action="{{ route('gedung.aktivitas.reject', $jadwal->id) }}">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-semibold text-slate-700 mb-2">
                    Alasan Rejection <span class="text-red-500">*</span>
                </label>
                <textarea 
                    name="rejection_reason" 
                    rows="4" 
                    required
                    class="w-full px-4 py-3 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-red-500" 
                    placeholder="Jelaskan alasan rejection agar karyawan bisa memperbaiki..."
                ></textarea>
                <p class="text-xs text-slate-500 mt-1">Karyawan akan melihat alasan ini dan harus input ulang</p>
            </div>

            <div class="flex gap-3">
                <button 
                    type="button"
                    onclick="document.getElementById('rejectModal').classList.add('hidden')"
                    class="flex-1 px-4 py-2 bg-slate-200 text-slate-700 rounded-lg font-semibold hover:bg-slate-300 transition-colors"
                >
                    Batal
                </button>
                <button 
                    type="submit"
                    class="flex-1 px-4 py-2 bg-red-600 text-white rounded-lg font-semibold hover:bg-red-700 transition-colors"
                >
                    Reject
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    const slider = document.getElementById('percentage-slider');
    const display = document.getElementById('percentage-display');
    
    if (slider) {
        slider.addEventListener('input', (e) => {
            display.textContent = e.target.value + '%';
        });
    }
</script>
@endsection
