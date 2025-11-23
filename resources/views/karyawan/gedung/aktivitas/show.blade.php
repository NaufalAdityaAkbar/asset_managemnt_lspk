@extends('karyawan.gedung.layouts.app')

@section('title', 'Input Data Teknis Perawatan')

@section('content')
<div class="w-full">
    <!-- Page Header -->
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-slate-900">Input Data Teknis</h1>
            <p class="text-slate-500 mt-1">Input catatan teknis, photo, dan keterangan sparepart</p>
        </div>
        <a href="{{ route('karyawan.gedung.aktivitas.index') }}" class="px-4 py-2 bg-slate-200 text-slate-700 rounded-lg text-sm font-semibold hover:bg-slate-300 transition-colors">
            Kembali
        </a>
    </div>

    @if(session('success'))
        <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg">
            <p class="text-green-700 font-semibold">{{ session('success') }}</p>
        </div>
    @endif

    <!-- Tabs Navigation -->
    <div class="mb-6 border-b border-slate-200">
        <div class="flex gap-8">
            <button onclick="switchTab('data-teknis')" class="tab-btn px-4 py-3 font-semibold text-slate-900 border-b-2 border-blue-600 transition-colors" data-tab="data-teknis">
                📝 Data Teknis
            </button>
            <button onclick="switchTab('tindakan-lanjutan')" class="tab-btn px-4 py-3 font-semibold text-slate-500 border-b-2 border-transparent hover:text-slate-700 transition-colors" data-tab="tindakan-lanjutan">
                ✅ Tindakan Lanjutan
            </button>
        </div>
    </div>

    <!-- Main Content -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left Column - Activity Info (Data Teknis Tab) -->
        <div class="lg:col-span-2" id="tab-content-data-teknis">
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
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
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
            </div>

            <!-- Rejection Alert -->
            @if($jadwal->approval_status === 'rejected' && $jadwal->rejection_reason)
                <div class="bg-red-50 border-l-4 border-red-500 rounded-lg p-6 mb-6 shadow-sm">
                    <div class="flex items-start gap-3">
                        <div class="flex-shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                        </div>
                        <div class="flex-1">
                            <h3 class="text-lg font-bold text-red-900 mb-2">❌ Data Teknis Di-Reject!</h3>
                            <p class="text-sm text-red-700 mb-3">Admin telah me-reject data teknis Anda. Silakan perbaiki dan input ulang.</p>
                            <div class="bg-white rounded-lg p-4 border border-red-200">
                                <p class="text-xs text-red-600 uppercase tracking-wider font-semibold mb-2">Alasan Rejection:</p>
                                <p class="text-sm text-red-900 font-medium">{{ $jadwal->rejection_reason }}</p>
                            </div>
                            <p class="text-xs text-red-600 mt-3">⚠️ Harap perbaiki sesuai feedback di atas dan submit ulang form di bawah ini.</p>
                        </div>
                    </div>
                </div>
            @elseif($jadwal->approval_status === 'approved')
                <div class="bg-green-50 border-l-4 border-green-500 rounded-lg p-6 mb-6 shadow-sm">
                    <div class="flex items-start gap-3">
                        <div class="flex-shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div class="flex-1">
                            <h3 class="text-lg font-bold text-green-900 mb-2">✓ Data Teknis Approved!</h3>
                            <p class="text-sm text-green-700">Admin telah menyetujui data teknis yang Anda input.</p>
                            @if($jadwal->approved_at)
                                <p class="text-xs text-green-600 mt-2">Approved pada: {{ $jadwal->approved_at->format('d M Y H:i') }}</p>
                            @endif
                        </div>
                    </div>
                </div>
            @elseif($jadwal->approval_status === 'pending' && $jadwal->catatan_teknis)
                <div class="bg-yellow-50 border-l-4 border-yellow-500 rounded-lg p-6 mb-6 shadow-sm">
                    <div class="flex items-start gap-3">
                        <div class="flex-shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-yellow-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div class="flex-1">
                            <h3 class="text-lg font-bold text-yellow-900 mb-2">⏳ Menunggu Review Admin</h3>
                            <p class="text-sm text-yellow-700">Data teknis Anda sedang direview oleh admin. Anda masih bisa melakukan update jika diperlukan.</p>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Technical Data Form -->
            <div class="bg-white rounded-lg border border-slate-200 shadow-sm p-6">
                <h2 class="text-lg font-bold text-slate-900 mb-4">Form Input Data Teknis</h2>
                
                <form method="POST" action="{{ route('karyawan.gedung.aktivitas.updateTechnical', $jadwal->id) }}" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <!-- Catatan Teknis -->
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">
                            Catatan Teknis <span class="text-red-500">*</span>
                        </label>
                        <textarea 
                            name="catatan_teknis" 
                            rows="5" 
                            class="w-full px-4 py-3 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('catatan_teknis') border-red-500 @enderror" 
                            placeholder="Masukkan catatan teknis detail mengenai pekerjaan yang dilakukan..."
                        >{{ old('catatan_teknis', $jadwal->catatan_teknis) }}</textarea>
                        @error('catatan_teknis')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Photo Before -->
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">
                            Photo Before (Sebelum Perawatan) <span class="text-red-500">*</span>
                        </label>
                        @if($jadwal->photo_before)
                            <div class="mb-3">
                                <p class="text-xs text-slate-500 mb-2">Photo saat ini:</p>
                                <img src="{{ asset('storage/' . $jadwal->photo_before) }}" alt="Current Photo Before" class="w-48 h-48 object-cover rounded-lg border border-slate-200">
                            </div>
                        @endif
                        <input 
                            type="file" 
                            name="photo_before" 
                            accept="image/jpeg,image/png,image/jpg"
                            class="w-full px-4 py-3 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('photo_before') border-red-500 @enderror"
                        >
                        <p class="text-xs text-slate-500 mt-1">Format: JPG, PNG. Max: 5MB</p>
                        @error('photo_before')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Photo After -->
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">
                            Photo After (Sesudah Perawatan)
                        </label>
                        @if($jadwal->photo_after)
                            <div class="mb-3">
                                <p class="text-xs text-slate-500 mb-2">Photo saat ini:</p>
                                <img src="{{ asset('storage/' . $jadwal->photo_after) }}" alt="Current Photo After" class="w-48 h-48 object-cover rounded-lg border border-slate-200">
                            </div>
                        @endif
                        <input 
                            type="file" 
                            name="photo_after" 
                            accept="image/jpeg,image/png,image/jpg"
                            class="w-full px-4 py-3 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('photo_after') border-red-500 @enderror"
                        >
                        <p class="text-xs text-slate-500 mt-1">Format: JPG, PNG. Max: 5MB</p>
                        @error('photo_after')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Keterangan Sparepart -->
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">
                            Keterangan Sparepart
                        </label>
                        <textarea 
                            name="keterangan_sparepart" 
                            rows="4" 
                            class="w-full px-4 py-3 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('keterangan_sparepart') border-red-500 @enderror" 
                            placeholder="Contoh: Ganti bearing AC, beli filter udara baru, dll..."
                        >{{ old('keterangan_sparepart', $jadwal->keterangan_sparepart) }}</textarea>
                        @error('keterangan_sparepart')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Status -->
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">
                            Status Pekerjaan <span class="text-red-500">*</span>
                        </label>
                        <select 
                            name="status" 
                            class="w-full px-4 py-3 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('status') border-red-500 @enderror"
                        >
                            <option value="pending" {{ old('status', $jadwal->status) === 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="proses" {{ old('status', $jadwal->status) === 'proses' ? 'selected' : '' }}>Sedang Proses</option>
                            <option value="selesai" {{ old('status', $jadwal->status) === 'selesai' ? 'selected' : '' }}>Selesai</option>
                        </select>
                        @error('status')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Persentase -->
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">
                            Persentase Penyelesaian
                        </label>
                        <input 
                            type="range" 
                            name="persentase_selesai" 
                            min="0" 
                            max="100" 
                            value="{{ old('persentase_selesai', $jadwal->persentase_selesai) }}" 
                            class="w-full" 
                            id="percentage-slider"
                        >
                        <div class="flex justify-between items-center mt-2">
                            <span class="text-xs text-slate-500">0%</span>
                            <span class="text-lg font-bold text-blue-600" id="percentage-display">{{ old('persentase_selesai', $jadwal->persentase_selesai) }}%</span>
                            <span class="text-xs text-slate-500">100%</span>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="flex gap-3">
                        <button 
                            type="submit" 
                            class="flex-1 px-6 py-3 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 transition-colors"
                        >
                            💾 Simpan Data Teknis
                        </button>
                        <a 
                            href="{{ route('karyawan.gedung.aktivitas.index') }}" 
                            class="px-6 py-3 bg-slate-200 text-slate-700 rounded-lg font-semibold hover:bg-slate-300 transition-colors"
                        >
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Tindakan Lanjutan Tab Content -->
        <div class="lg:col-span-2 hidden" id="tab-content-tindakan-lanjutan">
            @include('karyawan.gedung.tindak-lanjut.tab-content')
        </div>

        <!-- Right Column - Current Status -->
        <div class="lg:col-span-1">
            <!-- Status Card -->
            <div class="bg-white rounded-lg border border-slate-200 shadow-sm p-6 mb-6">
                <h2 class="text-lg font-bold text-slate-900 mb-4">Status Saat Ini</h2>
                
                <div class="mb-6">
                    <span class="inline-block px-4 py-2 text-sm font-bold rounded-full
                        @if($jadwal->status === 'pending') bg-gray-100 text-gray-800 @endif
                        @if($jadwal->status === 'proses') bg-blue-100 text-blue-800 @endif
                        @if($jadwal->status === 'selesai') bg-green-100 text-green-800 @endif">
                        {{ ucfirst($jadwal->status) }}
                    </span>
                </div>

                <div class="p-4 bg-amber-50 rounded-lg border border-amber-200">
                    <p class="text-sm text-amber-700 font-semibold">⚠️ Mode Input Karyawan</p>
                    <p class="text-xs text-amber-600 mt-2">Anda bertanggung jawab untuk input data teknis perawatan.</p>
                </div>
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

    // Tab switching functionality
    function switchTab(tabName) {
        // Hide all tabs
        document.querySelectorAll('[id^="tab-content-"]').forEach(el => {
            el.classList.add('hidden');
        });
        
        // Show selected tab
        document.getElementById(`tab-content-${tabName}`).classList.remove('hidden');
        
        // Update button styling
        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.classList.remove('text-slate-900', 'border-blue-600');
            btn.classList.add('text-slate-500', 'border-transparent', 'hover:text-slate-700');
        });
        
        const activeBtn = document.querySelector(`[data-tab="${tabName}"]`);
        activeBtn.classList.remove('text-slate-500', 'border-transparent', 'hover:text-slate-700');
        activeBtn.classList.add('text-slate-900', 'border-blue-600');
    }
</script>
@endsection
