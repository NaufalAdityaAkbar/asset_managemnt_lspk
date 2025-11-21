@extends('superadmin.layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-slate-900">Dashboard Overview</h1>
        <p class="text-slate-500 mt-1">Selamat datang kembali, Superadmin.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <!-- Card Gedung -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between mb-4">
                <div class="p-3 rounded-lg bg-blue-50 text-blue-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                </div>
                <span class="text-xs font-medium px-2.5 py-0.5 rounded-full bg-green-100 text-green-800">Aktif</span>
            </div>
            <h3 class="text-lg font-semibold text-slate-900">Admin Gedung</h3>
            <p class="text-slate-500 text-sm mt-1">Kelola administrator untuk manajemen aset gedung.</p>
            <div class="mt-4 pt-4 border-t border-slate-100">
                <a href="{{ route('superadmin.gedung.index') }}" class="text-sm font-medium text-blue-600 hover:text-blue-700 flex items-center">
                    Lihat Admin <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                </a>
            </div>
        </div>

        <!-- Card ATK -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between mb-4">
                <div class="p-3 rounded-lg bg-indigo-50 text-indigo-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                    </svg>
                </div>
                <span class="text-xs font-medium px-2.5 py-0.5 rounded-full bg-green-100 text-green-800">Aktif</span>
            </div>
            <h3 class="text-lg font-semibold text-slate-900">Admin ATK</h3>
            <p class="text-slate-500 text-sm mt-1">Kelola administrator untuk manajemen alat tulis kantor.</p>
            <div class="mt-4 pt-4 border-t border-slate-100">
                <a href="{{ route('superadmin.atk.index') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-700 flex items-center">
                    Lihat Admin <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                </a>
            </div>
        </div>

        <!-- Card BMN -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between mb-4">
                <div class="p-3 rounded-lg bg-purple-50 text-purple-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                    </svg>
                </div>
                <span class="text-xs font-medium px-2.5 py-0.5 rounded-full bg-green-100 text-green-800">Aktif</span>
            </div>
            <h3 class="text-lg font-semibold text-slate-900">Admin BMN</h3>
            <p class="text-slate-500 text-sm mt-1">Kelola administrator untuk manajemen barang milik negara.</p>
            <div class="mt-4 pt-4 border-t border-slate-100">
                <a href="{{ route('superadmin.bmn.index') }}" class="text-sm font-medium text-purple-600 hover:text-purple-700 flex items-center">
                    Lihat Admin <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                </a>
            </div>
        </div>
    </div>
@endsection
