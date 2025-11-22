@extends('karyawan.gedung.layouts.app')

@section('title', 'Dashboard Karyawan Gedung')

@section('content')
<div class="w-full">
    <!-- Page Header -->
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-slate-900">Dashboard Karyawan</h1>
        <p class="text-slate-500 mt-1">Selamat datang, {{ auth()->user()->name }}</p>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <!-- Pending -->
        <div class="bg-gradient-to-br from-yellow-50 to-yellow-100 border border-yellow-200 rounded-lg p-6 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-yellow-600 uppercase tracking-wider font-semibold mb-1">Pending</p>
                    <p class="text-3xl font-bold text-yellow-900">{{ $stats['pending'] }}</p>
                </div>
                <div class="w-12 h-12 bg-yellow-200 rounded-full flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-yellow-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Proses -->
        <div class="bg-gradient-to-br from-blue-50 to-blue-100 border border-blue-200 rounded-lg p-6 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-blue-600 uppercase tracking-wider font-semibold mb-1">Sedang Proses</p>
                    <p class="text-3xl font-bold text-blue-900">{{ $stats['proses'] }}</p>
                </div>
                <div class="w-12 h-12 bg-blue-200 rounded-full flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-blue-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Selesai Hari Ini -->
        <div class="bg-gradient-to-br from-green-50 to-green-100 border border-green-200 rounded-lg p-6 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-green-600 uppercase tracking-wider font-semibold mb-1">Selesai Hari Ini</p>
                    <p class="text-3xl font-bold text-green-900">{{ $stats['selesai_today'] }}</p>
                </div>
                <div class="w-12 h-12 bg-green-200 rounded-full flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-green-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Tasks -->
    <div class="bg-white rounded-lg border border-slate-200 shadow-sm">
        <div class="p-6 border-b border-slate-200">
            <h2 class="text-lg font-bold text-slate-900">Tugas Terbaru</h2>
            <p class="text-sm text-slate-500 mt-1">Daftar tugas perawatan yang perlu dikerjakan</p>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-slate-50 border-b border-slate-200">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Aktivitas</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Aset</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Jatuh Tempo</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse($recentTasks as $task)
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="px-6 py-4">
                                <p class="text-sm font-semibold text-slate-900">{{ $task->aktivitasPerawatan->aktivitas_1 }}</p>
                            </td>
                            <td class="px-6 py-4">
                                <p class="text-sm text-slate-600">{{ $task->aktivitasPerawatan->asetGedung->nama_aset ?? 'N/A' }}</p>
                            </td>
                            <td class="px-6 py-4">
                                <p class="text-sm {{ $task->isOverdue() ? 'text-red-600 font-semibold' : 'text-slate-600' }}">
                                    {{ $task->tanggal_jatuh_tempo->format('d M Y') }}
                                </p>
                                <p class="text-xs text-slate-500">{{ $task->tanggal_jatuh_tempo->diffForHumans() }}</p>
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-block px-3 py-1 text-xs font-bold rounded-full
                                    @if($task->status === 'pending') bg-gray-100 text-gray-800 @endif
                                    @if($task->status === 'proses') bg-blue-100 text-blue-800 @endif
                                    @if($task->status === 'selesai') bg-green-100 text-green-800 @endif">
                                    {{ ucfirst($task->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <a href="{{ route('karyawan.gedung.aktivitas.show', $task->id) }}" class="text-green-600 hover:text-green-700 font-semibold text-sm">
                                    Input Data →
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-slate-500">
                                Tidak ada tugas saat ini
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($recentTasks->count() > 0)
            <div class="p-4 border-t border-slate-200 bg-slate-50">
                <a href="{{ route('karyawan.gedung.aktivitas.index') }}" class="text-green-600 hover:text-green-700 font-semibold text-sm">
                    Lihat Semua Tugas →
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
