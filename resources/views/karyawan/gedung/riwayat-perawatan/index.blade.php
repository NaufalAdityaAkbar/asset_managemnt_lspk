@extends('karyawan.gedung.layouts.app')

@section('title', 'Riwayat Perawatan')

@section('content')
<div class="w-full">
    <!-- Page Header - Horizontal -->
    <div class="mb-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold text-slate-900">Riwayat Perawatan</h1>
            <p class="text-slate-500 mt-1">History lengkap perawatan aset dan tindakan lanjutan</p>
        </div>
        <a href="{{ route('karyawan.gedung.riwayat-perawatan.export') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 transition-colors whitespace-nowrap">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
            Download PDF
        </a>
    </div>

    <!-- Alert Messages -->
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

    <!-- Summary Stats - Horizontal -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <!-- Total -->
        <div class="bg-white border border-slate-200 rounded-lg p-4 shadow-sm">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-slate-100 rounded-lg flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-slate-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </div>
                <div>
                    <p class="text-xs text-slate-500 uppercase tracking-wider font-semibold">Total</p>
                    <p class="text-2xl font-bold text-slate-900">{{ $summary['total'] }}</p>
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

        <!-- Proses -->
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
    </div>

    <!-- Riwayat Perawatan List -->
    <div class="bg-white rounded-lg border border-slate-200 shadow-sm">
        <div class="p-6 border-b border-slate-200">
            <h2 class="text-lg font-bold text-slate-900">Riwayat Perawatan Detail</h2>
        </div>

        @if($riwayat->count() > 0)
            <div class="divide-y divide-slate-200">
                @foreach($riwayat as $item)
                    <div class="p-6 hover:bg-slate-50 transition-colors">
                        <!-- Header dengan Status -->
                        <div class="flex items-start justify-between gap-4 mb-4">
                            <div class="flex-1">
                                <div class="flex items-center gap-3 mb-2">
                                    <h3 class="text-lg font-bold text-slate-900">
                                        {{ $item->aktivitasPerawatan->aktivitas_1 }}
                                    </h3>
                                    <span class="inline-block px-3 py-1 text-xs font-bold rounded-full
                                        @if($item->status === 'pending') bg-yellow-100 text-yellow-800
                                        @elseif($item->status === 'proses') bg-blue-100 text-blue-800
                                        @else bg-green-100 text-green-800 @endif">
                                        {{ ucfirst($item->status) }}
                                    </span>
                                </div>
                                <p class="text-sm text-slate-600">
                                    🏢 <strong>Aset:</strong> {{ $item->aktivitasPerawatan->asetGedung->nama_aset ?? 'N/A' }}
                                    <span class="text-slate-400">| 📍 {{ $item->aktivitasPerawatan->asetGedung->lokasi_aset ?? '' }}</span>
                                </p>
                            </div>
                        </div>

                        <!-- Jadwal Info -->
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-4 text-sm text-slate-600">
                            <div>
                                <span class="font-semibold text-slate-700">📅 Jadwal:</span>
                                <p>{{ $item->tanggal_jadwal->format('d M Y') }}</p>
                            </div>
                            <div>
                                <span class="font-semibold text-slate-700">⏰ Jatuh Tempo:</span>
                                <p>{{ $item->tanggal_jatuh_tempo->format('d M Y') }}</p>
                            </div>
                            <div>
                                <span class="font-semibold text-slate-700">✅ Progress:</span>
                                <p>{{ $item->persentase_selesai }}%</p>
                            </div>
                            @if($item->tanggal_selesai)
                                <div>
                                    <span class="font-semibold text-slate-700">🏁 Selesai:</span>
                                    <p>{{ $item->tanggal_selesai->format('d M Y H:i') }}</p>
                                </div>
                            @endif
                        </div>

                        <!-- Catatan -->
                        @if($item->catatan)
                            <div class="mb-4 p-3 bg-slate-50 rounded border border-slate-200">
                                <p class="text-sm text-slate-700"><strong>📝 Catatan:</strong> {{ $item->catatan }}</p>
                            </div>
                        @endif

                        <!-- Tindakan Lanjutan -->
                        @if($item->tindakLanjuts->count() > 0)
                            <div class="mb-4">
                                <h4 class="text-sm font-semibold text-slate-700 mb-3">Tindakan Lanjutan:</h4>
                                <div class="space-y-2">
                                    @foreach($item->tindakLanjuts as $tindakan)
                                        <div class="p-3 bg-slate-50 rounded border-l-4 
                                            @if($tindakan->status === 'pending') border-yellow-400
                                            @elseif($tindakan->status === 'berjalan') border-blue-400
                                            @else border-green-400 @endif">
                                            <div class="flex items-start justify-between">
                                                <div>
                                                    <p class="text-sm font-semibold text-slate-900">{{ $tindakan->jenis_perbaikan }}</p>
                                                    <p class="text-xs text-slate-600 mt-1">
                                                        👤 <strong>Vendor:</strong> {{ $tindakan->vendor }}
                                                        @if($tindakan->biaya)
                                                            | 💰 Rp {{ number_format($tindakan->biaya, 0, ',', '.') }}
                                                        @endif
                                                    </p>
                                                    @if($tindakan->catatan)
                                                        <p class="text-xs text-slate-600 mt-1">📌 {{ substr($tindakan->catatan, 0, 100) }}...</p>
                                                    @endif
                                                </div>
                                                <span class="inline-block px-2 py-1 text-xs font-bold rounded
                                                    @if($tindakan->status === 'pending') bg-yellow-100 text-yellow-800
                                                    @elseif($tindakan->status === 'berjalan') bg-blue-100 text-blue-800
                                                    @else bg-green-100 text-green-800 @endif">
                                                    {{ ucfirst($tindakan->status) }}
                                                </span>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <!-- Detail Link -->
                        <div class="flex gap-2">
                            <a href="{{ route('karyawan.gedung.aktivitas.show', $item->id) }}" class="inline-flex items-center gap-1 px-4 py-2 text-sm font-semibold text-green-600 border border-green-600 rounded-lg hover:bg-green-50 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                Lihat Detail
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="px-6 py-4 border-t border-slate-200">
                {{ $riwayat->links() }}
            </div>
        @else
            <div class="p-12 text-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-16 h-16 text-slate-300 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <p class="text-slate-500 font-semibold mb-2">Belum Ada Riwayat Perawatan</p>
                <p class="text-sm text-slate-400">Mulai kerjakan aktivitas perawatan untuk membuat riwayat.</p>
            </div>
        @endif
    </div>
</div>
@endsection
