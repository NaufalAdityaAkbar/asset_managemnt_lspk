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
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left Column - Main Info -->
        <div class="lg:col-span-2">
            <!-- Activity Details Card -->
            <div class="bg-white rounded-lg border border-slate-200 shadow-sm p-6 mb-6">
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
            <div class="bg-white rounded-lg border border-slate-200 shadow-sm p-6 mb-6">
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

            <!-- Notes Section -->
            <div class="bg-white rounded-lg border border-slate-200 shadow-sm p-6">
                <h2 class="text-lg font-bold text-slate-900 mb-4">Catatan</h2>
                <p class="text-slate-600">{{ $jadwal->catatan ?? 'Belum ada catatan' }}</p>
            </div>
        </div>

        <!-- Right Column - Status & Actions -->
        <div class="lg:col-span-1">
            <!-- Status Card -->
            <div class="bg-white rounded-lg border border-slate-200 shadow-sm p-6 mb-6">
                <h2 class="text-lg font-bold text-slate-900 mb-4">Status</h2>
                
                <div class="mb-6">
                    <span class="inline-block px-4 py-2 text-sm font-bold rounded-full
                        @if($jadwal->status === 'pending') bg-gray-100 text-gray-800 @endif
                        @if($jadwal->status === 'proses') bg-blue-100 text-blue-800 @endif
                        @if($jadwal->status === 'selesai') bg-green-100 text-green-800 @endif">
                        {{ ucfirst($jadwal->status) }}
                    </span>
                </div>

                @if($jadwal->status !== 'selesai')
                    <form method="POST" action="{{ route('gedung.aktivitas.updateStatus', $jadwal->id) }}" class="space-y-4">
                        @csrf
                        @method('PUT')

                        <div>
                            <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-2">
                                Ubah Status
                            </label>
                            <select name="status" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="pending" {{ $jadwal->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="proses" {{ $jadwal->status === 'proses' ? 'selected' : '' }}>Proses</option>
                                <option value="selesai">Selesai</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-2">
                                Persentase Selesai
                            </label>
                            <input type="range" name="persentase_selesai" min="0" max="100" value="{{ $jadwal->persentase_selesai }}" class="w-full" id="percentage-slider">
                            <div class="flex justify-between items-center mt-2">
                                <span class="text-xs text-slate-500">0%</span>
                                <span class="text-sm font-bold text-blue-600" id="percentage-display">{{ $jadwal->persentase_selesai }}%</span>
                                <span class="text-xs text-slate-500">100%</span>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-2">
                                Tambah Catatan
                            </label>
                            <textarea name="catatan" rows="3" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Masukkan catatan...">{{ $jadwal->catatan }}</textarea>
                        </div>

                        <button type="submit" class="w-full px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-semibold hover:bg-blue-700 transition-colors">
                            Simpan Perubahan
                        </button>
                    </form>
                @else
                    <div class="p-4 bg-green-50 rounded-lg border border-green-200">
                        <p class="text-sm text-green-700 font-semibold">✓ Aktivitas ini sudah selesai</p>
                        @if($jadwal->tanggal_selesai)
                            <p class="text-xs text-green-600 mt-2">Selesai pada: {{ $jadwal->tanggal_selesai->format('d M Y H:i') }}</p>
                        @endif
                    </div>
                @endif
            </div>

            <!-- Progress Card -->
            <div class="bg-white rounded-lg border border-slate-200 shadow-sm p-6">
                <h2 class="text-lg font-bold text-slate-900 mb-4">Progres</h2>
                
                <div class="mb-2">
                    <div class="flex justify-between items-center mb-2">
                        <span class="text-sm font-semibold text-slate-600">Kemajuan</span>
                        <span class="text-sm font-bold text-blue-600">{{ $jadwal->persentase_selesai }}%</span>
                    </div>
                    <div class="w-full bg-slate-200 rounded-full h-3 overflow-hidden">
                        <div class="bg-blue-600 h-3 transition-all duration-300" style="width: {{ $jadwal->persentase_selesai }}%"></div>
                    </div>
                </div>

                <div class="mt-4 space-y-2 text-xs text-slate-600">
                    <div class="flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>Dibuat: {{ $jadwal->created_at->format('d M Y H:i') }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>Diubah: {{ $jadwal->updated_at->format('d M Y H:i') }}</span>
                    </div>
                </div>
            </div>
        </div>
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
