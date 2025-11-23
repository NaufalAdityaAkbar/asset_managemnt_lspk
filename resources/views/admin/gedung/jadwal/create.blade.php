@extends('admin.gedung.layouts.app')

@section('title', 'Tambah Jadwal Aktivitas')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-gray-900 mb-6">Tambah Jadwal Aktivitas</h1>

    <!-- Error Messages -->
    @if($errors->any())
    <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg">
        <p class="text-red-700 font-semibold mb-2">Validasi gagal:</p>
        <ul class="list-disc list-inside text-red-600 text-sm">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <div class="bg-white rounded-lg shadow p-6 max-w-2xl">
        <form method="POST" action="{{ route('gedung.jadwal.store') }}" class="space-y-6">
            @csrf

            <!-- Aktivitas Perawatan -->
            <div>
                <label for="aktivitas_perawatan_id" class="block text-sm font-semibold text-gray-700 mb-2">
                    Aktivitas Perawatan <span class="text-red-600">*</span>
                </label>
                <select id="aktivitas_perawatan_id" name="aktivitas_perawatan_id" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg @error('aktivitas_perawatan_id') border-red-500 @enderror">
                    <option value="">- Pilih Aktivitas -</option>
                    @foreach($perawatans as $perawatan)
                    <option value="{{ $perawatan->id }}"
                        {{ old('aktivitas_perawatan_id') == $perawatan->id ? 'selected' : '' }}>
                        {{ $perawatan->aktivitas_1 }} - {{ $perawatan->asetGedung->nama_aset }}
                    </option>
                    @endforeach
                </select>
                @error('aktivitas_perawatan_id')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Tanggal Jadwal -->
            <div>
                <label for="tanggal_jadwal" class="block text-sm font-semibold text-gray-700 mb-2">
                    Tanggal Jadwal <span class="text-red-600">*</span>
                </label>
                <input type="date" id="tanggal_jadwal" name="tanggal_jadwal" required
                    value="{{ old('tanggal_jadwal') }}"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg @error('tanggal_jadwal') border-red-500 @enderror">
                @error('tanggal_jadwal')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Tanggal Jatuh Tempo -->
            <div>
                <label for="tanggal_jatuh_tempo" class="block text-sm font-semibold text-gray-700 mb-2">
                    Tanggal Jatuh Tempo <span class="text-red-600">*</span>
                </label>
                <input type="date" id="tanggal_jatuh_tempo" name="tanggal_jatuh_tempo" required
                    value="{{ old('tanggal_jatuh_tempo') }}"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg @error('tanggal_jatuh_tempo') border-red-500 @enderror">
                @error('tanggal_jatuh_tempo')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Status -->
            <div>
                <label for="status" class="block text-sm font-semibold text-gray-700 mb-2">
                    Status <span class="text-red-600">*</span>
                </label>
                <select id="status" name="status" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg @error('status') border-red-500 @enderror">
                    <option value="">- Pilih Status -</option>
                    <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="proses" {{ old('status') == 'proses' ? 'selected' : '' }}>Proses</option>
                    <option value="selesai" {{ old('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                </select>
                @error('status')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Catatan -->
            <div>
                <label for="catatan" class="block text-sm font-semibold text-gray-700 mb-2">Catatan</label>
                <textarea id="catatan" name="catatan" rows="4"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg @error('catatan') border-red-500 @enderror"
                    placeholder="Masukkan catatan...">{{ old('catatan') }}</textarea>
                @error('catatan')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Buttons -->
            <div class="flex gap-4">
                <button type="submit"
                    class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-semibold transition">
                    Simpan Jadwal
                </button>
                <a href="{{ route('gedung.jadwal.index') }}"
                    class="px-6 py-2 bg-gray-400 text-white rounded-lg hover:bg-gray-500 font-semibold transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection