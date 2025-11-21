@extends('admin.gedung.layouts.app')

@section('title', 'List Aktivitas - Jadwal Perawatan')

@section('content')
<div class="w-full">
    <!-- Page Header -->
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-slate-900">Jadwal Aktivitas Perawatan</h1>
        <p class="text-slate-500 mt-1">Kelola dan pantau jadwal aktivitas perawatan aset</p>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-8">
        <!-- Pending Card -->
        <div class="bg-gradient-to-br from-gray-50 to-gray-100 border border-gray-200 rounded-lg p-4 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-600 uppercase tracking-wider font-semibold">Pending</p>
                    <p class="text-2xl font-bold text-gray-900 mt-1">{{ $summary['pending'] ?? 0 }}</p>
                </div>
                <div class="w-12 h-12 bg-gray-200 rounded-full flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Proses Card -->
        <div class="bg-gradient-to-br from-blue-50 to-blue-100 border border-blue-200 rounded-lg p-4 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-blue-600 uppercase tracking-wider font-semibold">Proses</p>
                    <p class="text-2xl font-bold text-blue-900 mt-1">{{ $summary['proses'] ?? 0 }}</p>
                </div>
                <div class="w-12 h-12 bg-blue-200 rounded-full flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Selesai Card -->
        <div class="bg-gradient-to-br from-green-50 to-green-100 border border-green-200 rounded-lg p-4 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-green-600 uppercase tracking-wider font-semibold">Selesai</p>
                    <p class="text-2xl font-bold text-green-900 mt-1">{{ $summary['selesai'] ?? 0 }}</p>
                </div>
                <div class="w-12 h-12 bg-green-200 rounded-full flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Terlewat Card -->
        <div class="bg-gradient-to-br from-red-50 to-red-100 border border-red-200 rounded-lg p-4 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-red-600 uppercase tracking-wider font-semibold">Terlewat</p>
                    <p class="text-2xl font-bold text-red-900 mt-1">{{ $summary['overdue'] ?? 0 }}</p>
                </div>
                <div class="w-12 h-12 bg-red-200 rounded-full flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4v2m0 0v2m0-8v-2m0 8v2m0-10V5m0 8v2m7-2h2m-2 0h2m0 0h2" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Mendekati Card -->
        <div class="bg-gradient-to-br from-yellow-50 to-yellow-100 border border-yellow-200 rounded-lg p-4 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-yellow-600 uppercase tracking-wider font-semibold">Mendekati</p>
                    <p class="text-2xl font-bold text-yellow-900 mt-1">{{ $summary['near_due'] ?? 0 }}</p>
                </div>
                <div class="w-12 h-12 bg-yellow-200 rounded-full flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-yellow-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter & Search Section -->
    <div class="bg-white rounded-lg border border-slate-200 p-4 mb-6 shadow-sm">
        <div class="flex flex-col md:flex-row gap-4">
            <div class="flex-1">
                <input type="text" placeholder="Cari aktivitas..." class="w-full px-4 py-2 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <select class="px-4 py-2 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option value="">Semua Status</option>
                <option value="pending">Pending</option>
                <option value="proses">Proses</option>
                <option value="selesai">Selesai</option>
            </select>
            <button class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-semibold hover:bg-blue-700 transition-colors">Filter</button>
        </div>
    </div>

    <!-- Table Section -->
    <div class="bg-white rounded-lg border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-slate-50 border-b border-slate-200">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Aktivitas</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Aset</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Jadwal</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Jatuh Tempo</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-center text-xs font-semibold text-slate-600 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse($jadwals as $jadwal)
                        @php
                            $statusColor = match($jadwal->status) {
                                'pending' => 'gray',
                                'proses' => 'blue',
                                'selesai' => 'green',
                                default => 'gray'
                            };
                            $dueDateColor = $jadwal->isOverdue() ? 'red' : ($jadwal->isNearDueDate() ? 'yellow' : 'green');
                        @endphp
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="px-6 py-4">
                                <div class="text-sm font-semibold text-slate-900">{{ $jadwal->aktivitasPerawatan->aktivitas_1 }}</div>
                                @if($jadwal->aktivitasPerawatan->aktivitas_2)
                                    <p class="text-xs text-slate-500">{{ $jadwal->aktivitasPerawatan->aktivitas_2 }}</p>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm text-slate-900">{{ $jadwal->aktivitasPerawatan->asetGedung->nama_aset ?? 'N/A' }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm text-slate-900">{{ $jadwal->tanggal_jadwal->format('d M Y') }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm text-slate-900">
                                    <span class="font-semibold">{{ $jadwal->tanggal_jatuh_tempo->format('d M Y') }}</span>
                                    <div class="text-xs text-slate-500 mt-1">
                                        @if($jadwal->isOverdue())
                                            <span class="text-red-600 font-semibold">{{ $jadwal->tanggal_jatuh_tempo->diffForHumans() }}</span>
                                        @elseif($jadwal->isNearDueDate())
                                            <span class="text-yellow-600 font-semibold">{{ $jadwal->tanggal_jatuh_tempo->diffForHumans() }}</span>
                                        @else
                                            <span class="text-green-600">{{ $jadwal->tanggal_jatuh_tempo->diffForHumans() }}</span>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-block px-3 py-1 text-xs font-semibold rounded-full 
                                    @if($statusColor === 'gray') bg-gray-100 text-gray-800 @endif
                                    @if($statusColor === 'blue') bg-blue-100 text-blue-800 @endif
                                    @if($statusColor === 'green') bg-green-100 text-green-800 @endif">
                                    {{ ucfirst($jadwal->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <a href="{{ route('gedung.aktivitas.show', $jadwal->id) }}" class="inline-block px-3 py-1 text-xs font-semibold text-blue-600 hover:text-blue-800">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-slate-500">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 mx-auto mb-2 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                <p class="text-sm">Belum ada jadwal aktivitas</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

            <!-- Pagination -->
        @if($jadwals->hasPages())
            <div class="px-6 py-4 border-t border-slate-200 bg-slate-50">
                {{ $jadwals->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
