@extends('admin.gedung.layouts.app')

@section('title', 'Dashboard Admin Gedung')

@section('content')
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-slate-900">Dashboard Admin Gedung</h1>
        <p class="text-slate-500 mt-2">Selamat datang di panel manajemen aset gedung LPSK.</p>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Total Gedung -->
        <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl shadow-lg p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-blue-100 text-sm font-medium">Total Gedung</p>
                    <h3 class="text-3xl font-bold mt-2">{{ $totalBuildings }}</h3>
                    <p class="text-blue-100 text-xs mt-1">Gedung aktif</p>
                </div>
                <div class="bg-white/20 p-3 rounded-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Total Ruangan -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-slate-500 text-sm font-medium">Total Ruangan</p>
                    <h3 class="text-3xl font-bold text-slate-900 mt-2">{{ $totalRuangan }}</h3>
                    <p class="text-slate-500 text-sm">Total Aset</p>
                </div>
                <div class="bg-indigo-50 p-3 rounded-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h4a1 1 0 011 1v7a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM14 5a1 1 0 011-1h4a1 1 0 011 1v7a1 1 0 01-1 1h-4a1 1 0 01-1-1V5zM4 16a1 1 0 011-1h4a1 1 0 011 1v3a1 1 0 01-1 1H5a1 1 0 01-1-1v-3zM14 16a1 1 0 011-1h4a1 1 0 011 1v3a1 1 0 01-1 1h-4a1 1 0 01-1-1v-3z" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Fasilitas -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-slate-500 text-sm font-medium">Fasilitas</p>
                    <h3 class="text-3xl font-bold text-slate-900 mt-2">{{ $scheduleStats['pending'] + $scheduleStats['proses'] }}</h3>
                    <p class="text-slate-500 text-sm">Aktif</p>
                </div>
                <div class="bg-purple-50 p-3 rounded-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Pemeliharaan -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-slate-500 text-sm font-medium">Pemeliharaan</p>
                    <h3 class="text-3xl font-bold text-slate-900 mt-2">{{ $scheduleStats['pending'] + $scheduleStats['proses'] }}</h3>
                    <p class="text-amber-600 text-xs mt-1 flex items-center">
                        <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                        </svg>
                        Dalam proses & pending
                    </p>
                </div>
                <div class="bg-amber-50 p-3 rounded-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Schedule Status Cards -->
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4 mb-8">
        <!-- Pending Card -->
        <div class="bg-white rounded-lg shadow-sm border border-slate-200 p-4">
            <div class="text-center">
                <p class="text-slate-600 text-xs font-semibold uppercase tracking-wide">Pending</p>
                <p class="text-2xl font-bold text-slate-900 mt-2">{{ $scheduleStats['pending'] }}</p>
                <p class="text-xs text-slate-500 mt-1">Menunggu</p>
            </div>
        </div>

        <!-- Proses Card -->
        <div class="bg-white rounded-lg shadow-sm border border-slate-200 p-4">
            <div class="text-center">
                <p class="text-blue-600 text-xs font-semibold uppercase tracking-wide">Proses</p>
                <p class="text-2xl font-bold text-blue-900 mt-2">{{ $scheduleStats['proses'] }}</p>
                <p class="text-xs text-slate-500 mt-1">Sedang berjalan</p>
            </div>
        </div>

        <!-- Selesai Card -->
        <div class="bg-white rounded-lg shadow-sm border border-slate-200 p-4">
            <div class="text-center">
                <p class="text-green-600 text-xs font-semibold uppercase tracking-wide">Selesai</p>
                <p class="text-2xl font-bold text-green-900 mt-2">{{ $scheduleStats['selesai'] }}</p>
                <p class="text-xs text-slate-500 mt-1">Terselesaikan</p>
            </div>
        </div>

        <!-- Overdue Card -->
        <div class="bg-white rounded-lg shadow-sm border border-red-200 p-4">
            <div class="text-center">
                <p class="text-red-600 text-xs font-semibold uppercase tracking-wide">Terlewat</p>
                <p class="text-2xl font-bold text-red-900 mt-2">{{ $scheduleStats['overdue'] }}</p>
                <p class="text-xs text-slate-500 mt-1">Melewati jadwal</p>
            </div>
        </div>

        <!-- Near Due Card -->
        <div class="bg-white rounded-lg shadow-sm border border-yellow-200 p-4">
            <div class="text-center">
                <p class="text-yellow-600 text-xs font-semibold uppercase tracking-wide">Mendekati</p>
                <p class="text-2xl font-bold text-yellow-900 mt-2">{{ $scheduleStats['near_due'] }}</p>
                <p class="text-xs text-slate-500 mt-1">3 hari lagi</p>
            </div>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
     

        <!-- Quick Actions & Activity -->
        <div class="lg:col-span-1 space-y-6">

            <!-- Recent Activity -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-200">
                    <h2 class="text-lg font-semibold text-slate-900">Aktivitas Terbaru</h2>
                </div>
                <div class="divide-y divide-slate-200">
                    @forelse($recentActivities as $activity)
                        <div class="px-6 py-3">
                            <p class="text-sm text-slate-900 font-medium">{{ $activity['nama'] }}</p>
                            <p class="text-xs text-slate-500 mt-1">{{ $activity['deskripsi'] }}</p>
                            <p class="text-xs text-slate-400 mt-1">{{ $activity['waktu'] }}</p>
                        </div>
                    @empty
                        <div class="px-6 py-8 text-center text-slate-500">
                            <p class="text-sm">Belum ada aktivitas</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
