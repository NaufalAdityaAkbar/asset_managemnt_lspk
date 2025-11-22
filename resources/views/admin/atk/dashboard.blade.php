@extends('admin.atk.layouts.app')

@section('title', 'Dashboard Admin ATK')

@section('content')
<div class="relative">
    <div class="absolute inset-0 -z-10">
        <div class="absolute -top-20 -left-20 w-72 h-72 bg-violet-200 rounded-full blur-3xl opacity-60"></div>
        <div class="absolute -bottom-24 -right-24 w-80 h-80 bg-blue-200 rounded-full blur-3xl opacity-60"></div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="col-span-1 lg:col-span-2 bg-white/80 backdrop-blur rounded-xl shadow-sm border border-slate-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-2xl font-semibold text-slate-900">Dashboard ATK</h2>
                    <p class="text-sm text-slate-600 mt-1">Kelola permohonan, pembelian, dan stock ATK</p>
                </div>
                <div class="flex gap-2">
                    <a href="{{ route('atk.master.index') }}" class="px-3 py-2 rounded-lg bg-violet-600 text-white hover:bg-violet-700">Master Barang</a>
                    <a href="#" class="px-3 py-2 rounded-lg bg-slate-900 text-white hover:bg-slate-700">Permohonan</a>
                    <a href="#" class="px-3 py-2 rounded-lg bg-blue-600 text-white hover:bg-blue-700">Pembelian</a>
                </div>
            </div>
            <div class="mt-6 grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="rounded-xl border border-slate-200 p-5 bg-gradient-to-br from-violet-50 to-white">
                    <p class="text-xs text-slate-600">Total Item</p>
                    <p class="text-3xl font-bold">—</p>
                </div>
                <div class="rounded-xl border border-slate-200 p-5 bg-gradient-to-br from-blue-50 to-white">
                    <p class="text-xs text-slate-600">Permohonan Aktif</p>
                    <p class="text-3xl font-bold">—</p>
                </div>
                <div class="rounded-xl border border-slate-200 p-5 bg-gradient-to-br from-sky-50 to-white">
                    <p class="text-xs text-slate-600">Pembelian Berjalan</p>
                    <p class="text-3xl font-bold">—</p>
                </div>
            </div>
            <div class="mt-6 rounded-xl border border-slate-200 p-6">
                <p class="text-sm font-semibold text-slate-900">Aktivitas Terbaru</p>
                <div class="mt-3 text-sm text-slate-600">Belum ada aktivitas terbaru.</div>
            </div>
        </div>
        <div class="bg-white/80 backdrop-blur rounded-xl shadow-sm border border-slate-200 p-6">
            <p class="text-sm font-semibold text-slate-900">Quick Actions</p>
            <div class="mt-3 grid grid-cols-1 gap-3">
                <a href="{{ route('atk.master.create') }}" class="w-full px-3 py-2 rounded-lg border border-slate-200 hover:bg-slate-50">Tambah Barang</a>
                <a href="#" class="w-full px-3 py-2 rounded-lg border border-slate-200 hover:bg-slate-50">Buat Permohonan</a>
                <a href="#" class="w-full px-3 py-2 rounded-lg border border-slate-200 hover:bg-slate-50">Input Pembelian</a>
            </div>
            <div class="mt-6 text-xs text-slate-500">Panel akan menampilkan metrik dan grafik begitu data tersedia.</div>
        </div>
    </div>
</div>
@endsection
