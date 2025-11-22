@extends('admin.atk.layouts.app')

@section('title', 'Edit Jenis Barang ATK')

@section('content')
<div class="max-w-xl">
    <h1 class="text-2xl font-semibold text-slate-900 mb-4">Edit Jenis</h1>
    <form method="post" action="{{ route('atk.jenis.update', $type->id) }}" class="space-y-4">
        @csrf
        @method('PUT')
        <div>
            <label class="text-sm text-slate-700">Kode</label>
            <input name="kode" value="{{ old('kode', $type->kode) }}" class="w-full px-3 py-2 rounded-lg border border-slate-200" />
            @error('kode')<div class="text-red-600 text-xs mt-1">{{ $message }}</div>@enderror
        </div>
        <div>
            <label class="text-sm text-slate-700">Nama</label>
            <input name="nama" value="{{ old('nama', $type->nama) }}" class="w-full px-3 py-2 rounded-lg border border-slate-200" />
            @error('nama')<div class="text-red-600 text-xs mt-1">{{ $message }}</div>@enderror
        </div>
        <div>
            <label class="text-sm text-slate-700">Keterangan</label>
            <textarea name="keterangan" class="w-full px-3 py-2 rounded-lg border border-slate-200" rows="3">{{ old('keterangan', $type->keterangan) }}</textarea>
            @error('keterangan')<div class="text-red-600 text-xs mt-1">{{ $message }}</div>@enderror
        </div>
        <div class="flex gap-2">
            <button class="px-4 py-2 rounded-lg bg-violet-600 text-white hover:bg-violet-700">Simpan</button>
            <a href="{{ route('atk.jenis.index') }}" class="px-4 py-2 rounded-lg border border-slate-200 hover:bg-slate-50">Batal</a>
        </div>
    </form>
    @if($errors->any())
        <div class="mt-4 bg-red-50 border border-red-200 text-red-700 px-3 py-2 rounded">Periksa input Anda.</div>
    @endif
</div>
@endsection

