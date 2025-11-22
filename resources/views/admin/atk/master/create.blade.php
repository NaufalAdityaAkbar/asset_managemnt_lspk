@extends('admin.atk.layouts.app')

@section('title', 'Tambah Barang ATK')

@section('content')
<div class="max-w-2xl">
    <h1 class="text-2xl font-semibold text-slate-900 mb-4">Tambah Barang</h1>
    <form method="post" action="{{ route('atk.master.store') }}" class="space-y-4">
        @csrf
        <div>
            <label class="text-sm text-slate-700">Kode Barang</label>
            <input name="kode_barang" value="{{ old('kode_barang') }}" class="w-full px-3 py-2 rounded-lg border border-slate-200" />
            @error('kode_barang')<div class="text-red-600 text-xs mt-1">{{ $message }}</div>@enderror
        </div>
        <div>
            <label class="text-sm text-slate-700">Nama</label>
            <input name="nama" value="{{ old('nama') }}" class="w-full px-3 py-2 rounded-lg border border-slate-200" />
            @error('nama')<div class="text-red-600 text-xs mt-1">{{ $message }}</div>@enderror
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <div>
                <label class="text-sm text-slate-700">Jenis</label>
                <select name="jenis_id" class="w-full px-3 py-2 rounded-lg border border-slate-200">
                    @foreach($types as $t)
                        <option value="{{ $t->id }}">{{ $t->nama }}</option>
                    @endforeach
                </select>
                @error('jenis_id')<div class="text-red-600 text-xs mt-1">{{ $message }}</div>@enderror
            </div>
            <div>
                <label class="text-sm text-slate-700">Satuan</label>
                <input name="satuan" value="{{ old('satuan') }}" class="w-full px-3 py-2 rounded-lg border border-slate-200" />
                @error('satuan')<div class="text-red-600 text-xs mt-1">{{ $message }}</div>@enderror
            </div>
            <div>
                <label class="text-sm text-slate-700">Stock Awal</label>
                <input type="number" min="0" name="stock_awal" value="{{ old('stock_awal', 0) }}" class="w-full px-3 py-2 rounded-lg border border-slate-200" />
                @error('stock_awal')<div class="text-red-600 text-xs mt-1">{{ $message }}</div>@enderror
            </div>
        </div>
        <div>
            <label class="text-sm text-slate-700">Lokasi Rak</label>
            <input name="lokasi_rak" value="{{ old('lokasi_rak') }}" class="w-full px-3 py-2 rounded-lg border border-slate-200" />
            @error('lokasi_rak')<div class="text-red-600 text-xs mt-1">{{ $message }}</div>@enderror
        </div>
        <div>
            <label class="text-sm text-slate-700">Keterangan</label>
            <textarea name="keterangan" class="w-full px-3 py-2 rounded-lg border border-slate-200" rows="3">{{ old('keterangan') }}</textarea>
            @error('keterangan')<div class="text-red-600 text-xs mt-1">{{ $message }}</div>@enderror
        </div>
        <div class="flex gap-2">
            <button class="px-4 py-2 rounded-lg bg-violet-600 text-white hover:bg-violet-700">Simpan</button>
            <a href="{{ route('atk.master.index') }}" class="px-4 py-2 rounded-lg border border-slate-200 hover:bg-slate-50">Batal</a>
        </div>
    </form>
    @if($errors->any())
        <div class="mt-4 bg-red-50 border border-red-200 text-red-700 px-3 py-2 rounded">Periksa input Anda.</div>
    @endif
</div>
@endsection
