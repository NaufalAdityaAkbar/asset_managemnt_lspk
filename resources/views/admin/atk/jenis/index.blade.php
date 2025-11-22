@extends('admin.atk.layouts.app')

@section('title', 'Master Jenis Barang ATK')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-2xl font-semibold text-slate-900">Master Jenis Barang</h1>
        <p class="text-sm text-slate-600">Kelola jenis untuk pengelompokan ATK</p>
    </div>
    <div class="flex gap-2">
        <a href="{{ route('atk.jenis.create') }}" class="px-3 py-2 rounded-lg bg-blue-600 text-white hover:bg-blue-700" aria-label="Tambah Jenis">Tambah Jenis</a>
    </div>
    </div>

<form method="get" class="mb-4">
    <div class="flex gap-2 items-center">
        <input type="text" name="q" value="{{ $q }}" placeholder="Cari kode/nama/keterangan" class="w-full px-3 py-2 rounded-lg border border-slate-200" />
        <button class="px-3 py-2 rounded-lg border border-slate-200 hover:bg-slate-50">Cari</button>
    </div>
    @if(session('success'))
        <div class="mt-4 bg-green-50 border border-green-200 text-green-700 px-3 py-2 rounded">{{ session('success') }}</div>
    @endif
</form>

<div class="overflow-x-auto bg-white rounded-xl border border-slate-200">
    <table class="min-w-full text-sm">
        <thead class="bg-slate-50">
            <tr>
                <th class="px-4 py-3 text-left">Kode</th>
                <th class="px-4 py-3 text-left">Nama</th>
                <th class="px-4 py-3 text-left">Keterangan</th>
                <th class="px-4 py-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($types as $t)
            <tr class="border-t border-slate-100">
                <td class="px-4 py-3">
                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-semibold bg-violet-100 text-violet-700">{{ $t->kode }}</span>
                </td>
                <td class="px-4 py-3">{{ $t->nama }}</td>
                <td class="px-4 py-3">{{ $t->keterangan }}</td>
                <td class="px-4 py-3 text-right">
                    <a href="{{ route('atk.jenis.edit', $t->id) }}" class="px-2 py-1 rounded border border-slate-200 hover:bg-slate-50">Edit</a>
                    <form action="{{ route('atk.jenis.destroy', $t->id) }}" method="post" class="inline" onsubmit="return confirm('Hapus jenis ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="px-2 py-1 rounded border border-red-200 text-red-600 hover:bg-red-50">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="px-4 py-6 text-center text-slate-500">Belum ada data</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

 
@endsection
