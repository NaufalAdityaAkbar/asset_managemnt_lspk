<!-- Tindakan Lanjutan Tab Content -->
<div>
    <!-- Info Header -->
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 mb-6">
        <div class="flex items-start gap-4">
            <div class="flex-shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <div class="flex-1">
                <h3 class="text-sm font-semibold text-blue-900">Tindakan Lanjutan</h3>
                <p class="text-sm text-blue-700 mt-1">Gunakan fitur ini untuk mencatat perbaikan atau tindakan lanjutan yang diperlukan ketika ada checklist yang gagal atau perlu dikerjakan oleh vendor/kontraktor.</p>
            </div>
        </div>
    </div>

    <!-- Summary Stats -->
    @php
        $pending = $jadwal->tindakLanjuts()->where('status', 'pending')->count();
        $berjalan = $jadwal->tindakLanjuts()->where('status', 'berjalan')->count();
        $selesai = $jadwal->tindakLanjuts()->where('status', 'selesai')->count();
    @endphp
    
    <div class="grid grid-cols-3 gap-4 mb-6">
        <div class="bg-white border border-slate-200 rounded-lg p-4">
            <p class="text-xs text-slate-500 uppercase tracking-wider font-semibold mb-1">⏳ Pending</p>
            <p class="text-2xl font-bold text-slate-900">{{ $pending }}</p>
        </div>
        <div class="bg-white border border-slate-200 rounded-lg p-4">
            <p class="text-xs text-slate-500 uppercase tracking-wider font-semibold mb-1">⚙️ Berjalan</p>
            <p class="text-2xl font-bold text-slate-900">{{ $berjalan }}</p>
        </div>
        <div class="bg-white border border-slate-200 rounded-lg p-4">
            <p class="text-xs text-slate-500 uppercase tracking-wider font-semibold mb-1">✅ Selesai</p>
            <p class="text-2xl font-bold text-slate-900">{{ $selesai }}</p>
        </div>
    </div>

    <!-- Add New Button -->
    <div class="mb-6">
        <a href="{{ route('karyawan.gedung.tindak-lanjut.index', $jadwal->id) }}" class="inline-flex items-center gap-2 px-6 py-3 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Kelola Tindakan Lanjutan
        </a>
    </div>

    <!-- List of Tindakan Lanjutan -->
    <div class="bg-white rounded-lg border border-slate-200 shadow-sm">
        @if($jadwal->tindakLanjuts()->exists())
            <div class="divide-y divide-slate-200">
                @foreach($jadwal->tindakLanjuts()->orderBy('created_at', 'DESC')->get() as $item)
                    <div class="p-6 hover:bg-slate-50 transition-colors">
                        <div class="flex items-start justify-between gap-4">
                            <div class="flex-1">
                                <!-- Status Badge -->
                                <div class="mb-3">
                                    <span class="inline-block px-3 py-1 text-xs font-bold rounded-full
                                        @if($item->status === 'pending') bg-yellow-100 text-yellow-800 @endif
                                        @if($item->status === 'berjalan') bg-blue-100 text-blue-800 @endif
                                        @if($item->status === 'selesai') bg-green-100 text-green-800 @endif">
                                        {{ ucfirst($item->status) }}
                                    </span>
                                </div>

                                <!-- Main Info -->
                                <h4 class="text-base font-bold text-slate-900 mb-2">{{ $item->jenis_perbaikan }}</h4>
                                
                                <div class="space-y-2 text-sm text-slate-600">
                                    <div class="flex items-center gap-2">
                                        <span class="font-semibold text-slate-700">👤 Vendor:</span>
                                        <span>{{ $item->vendor }}</span>
                                    </div>
                                    @if($item->biaya)
                                        <div class="flex items-center gap-2">
                                            <span class="font-semibold text-slate-700">💰 Biaya:</span>
                                            <span class="font-mono">Rp {{ number_format($item->biaya, 0, ',', '.') }}</span>
                                        </div>
                                    @endif
                                    @if($item->catatan)
                                        <div class="flex gap-2">
                                            <span class="font-semibold text-slate-700">📝 Catatan:</span>
                                            <span>{{ $item->catatan }}</span>
                                        </div>
                                    @endif
                                    <div class="flex items-center gap-2 text-xs text-slate-500">
                                        <span>Dibuat: {{ $item->created_at->format('d M Y H:i') }}</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Quick Actions -->
                            <div class="flex gap-2">
                                <a href="{{ route('karyawan.gedung.tindak-lanjut.index', $jadwal->id) }}" class="px-3 py-2 text-sm font-semibold text-blue-600 hover:text-blue-700 border border-blue-600 rounded-lg hover:bg-blue-50 transition-colors" title="Edit">
                                    ✏️
                                </a>
                                <a href="{{ route('karyawan.gedung.tindak-lanjut.index', $jadwal->id) }}" class="px-3 py-2 text-sm font-semibold text-red-600 hover:text-red-700 border border-red-600 rounded-lg hover:bg-red-50 transition-colors" title="Delete">
                                    🗑️
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Empty State Message (hidden) -->
        @else
            <div class="p-12 text-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-16 h-16 text-slate-300 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <p class="text-slate-500 font-semibold mb-2">Belum Ada Tindakan Lanjutan</p>
                <p class="text-sm text-slate-400 mb-4">Klik tombol "Kelola Tindakan Lanjutan" di atas untuk menambahkan tindakan lanjutan.</p>
            </div>
        @endif
    </div>

    <!-- Info Box -->
    <div class="mt-6 p-4 bg-amber-50 border border-amber-200 rounded-lg">
        <p class="text-sm text-amber-700">
            <strong>💡 Tip:</strong> Kunjungi halaman <strong>Tindakan Lanjutan</strong> di sidebar menu untuk mengelola semua tindakan lanjutan secara detail dengan form lengkap.
        </p>
    </div>
</div>
