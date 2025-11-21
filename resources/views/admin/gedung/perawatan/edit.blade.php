@extends('admin.gedung.layouts.app')

@section('title', 'Edit Aktivitas Perawatan')

@section('content')
    <div class="mb-6">
        <div class="flex items-center gap-3">
            <a href="{{ route('gedung.perawatan.index') }}" class="p-2 hover:bg-slate-100 rounded-lg transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-slate-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Edit Aktivitas Perawatan</h1>
                <p class="text-slate-500 mt-1">Perbarui data aktivitas perawatan aset gedung</p>
            </div>
        </div>
    </div>

    <!-- Form -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
        <form action="{{ route('gedung.perawatan.update', $perawatan) }}" method="POST">
            @csrf
            @method('PUT')

            <!-- Pilih Aset -->
            <div class="mb-6">
                <label for="aset_gedung_id" class="block text-sm font-medium text-slate-700 mb-2">
                    Pilih Aset <span class="text-red-500">*</span>
                </label>
                <select name="aset_gedung_id" id="aset_gedung_id" required class="w-full px-4 py-2.5 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('aset_gedung_id') border-red-500 @enderror">
                    <option value="">-- Pilih Aset --</option>
                    @foreach($asets as $aset)
                        <option value="{{ $aset->id }}" {{ (old('aset_gedung_id', $perawatan->aset_gedung_id) == $aset->id) ? 'selected' : '' }}>
                            {{ $aset->nama_aset }} ({{ $aset->kode_bmn }})
                        </option>
                    @endforeach
                </select>
                @error('aset_gedung_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Two Column Grid -->
            <div class="grid grid-cols-2 gap-6 mb-6">
                <!-- Aktivitas 1 -->
                <div>
                    <label for="aktivitas_1" class="block text-sm font-medium text-slate-700 mb-2">
                        Aktivitas 1 (pemeliharaan/perawatan/perizinan) <span class="text-red-500">*</span>
                    </label>
                    <select name="aktivitas_1" id="aktivitas_1" required class="w-full px-4 py-2.5 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('aktivitas_1') border-red-500 @enderror">
                        <option value="">-- Pilih Aktivitas --</option>
                        <option value="pemeliharaan" {{ old('aktivitas_1', $perawatan->aktivitas_1) == 'pemeliharaan' ? 'selected' : '' }}>Pemeliharaan</option>
                        <option value="perawatan" {{ old('aktivitas_1', $perawatan->aktivitas_1) == 'perawatan' ? 'selected' : '' }}>Perawatan</option>
                        <option value="perizinan" {{ old('aktivitas_1', $perawatan->aktivitas_1) == 'perizinan' ? 'selected' : '' }}>Perizinan</option>
                    </select>
                    @error('aktivitas_1')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Aktivitas 2 -->
                <div>
                    <label for="aktivitas_2" class="block text-sm font-medium text-slate-700 mb-2">
                        Aktivitas 2 (opsional)
                    </label>
                    <input type="text" name="aktivitas_2" id="aktivitas_2" value="{{ old('aktivitas_2', $perawatan->aktivitas_2) }}" class="w-full px-4 py-2.5 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('aktivitas_2') border-red-500 @enderror" placeholder="Masukkan aktivitas tambahan (opsional)">
                    @error('aktivitas_2')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Two Column Grid -->
            <div class="grid grid-cols-2 gap-6 mb-6">
                <!-- Periode -->
                <div>
                    <label for="periode" class="block text-sm font-medium text-slate-700 mb-2">
                        Periode: mingguan/bulanan/2-12 bulan/tahunan <span class="text-red-500">*</span>
                    </label>
                    <select name="periode" id="periode" required class="w-full px-4 py-2.5 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('periode') border-red-500 @enderror">
                        <option value="">-- Pilih Periode --</option>
                        <option value="mingguan" {{ old('periode', $perawatan->periode) == 'mingguan' ? 'selected' : '' }}>Mingguan</option>
                        <option value="bulanan" {{ old('periode', $perawatan->periode) == 'bulanan' ? 'selected' : '' }}>Bulanan</option>
                        <option value="2 bulan" {{ old('periode', $perawatan->periode) == '2 bulan' ? 'selected' : '' }}>2 Bulan</option>
                        <option value="3 bulan" {{ old('periode', $perawatan->periode) == '3 bulan' ? 'selected' : '' }}>3 Bulan</option>
                        <option value="4 bulan" {{ old('periode', $perawatan->periode) == '4 bulan' ? 'selected' : '' }}>4 Bulan</option>
                        <option value="5 bulan" {{ old('periode', $perawatan->periode) == '5 bulan' ? 'selected' : '' }}>5 Bulan</option>
                        <option value="6 bulan" {{ old('periode', $perawatan->periode) == '6 bulan' ? 'selected' : '' }}>6 Bulan</option>
                        <option value="7 bulan" {{ old('periode', $perawatan->periode) == '7 bulan' ? 'selected' : '' }}>7 Bulan</option>
                        <option value="8 bulan" {{ old('periode', $perawatan->periode) == '8 bulan' ? 'selected' : '' }}>8 Bulan</option>
                        <option value="9 bulan" {{ old('periode', $perawatan->periode) == '9 bulan' ? 'selected' : '' }}>9 Bulan</option>
                        <option value="10 bulan" {{ old('periode', $perawatan->periode) == '10 bulan' ? 'selected' : '' }}>10 Bulan</option>
                        <option value="11 bulan" {{ old('periode', $perawatan->periode) == '11 bulan' ? 'selected' : '' }}>11 Bulan</option>
                        <option value="12 bulan" {{ old('periode', $perawatan->periode) == '12 bulan' ? 'selected' : '' }}>12 Bulan</option>
                        <option value="tahunan" {{ old('periode', $perawatan->periode) == 'tahunan' ? 'selected' : '' }}>Tahunan</option>
                    </select>
                    @error('periode')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Tanggal Mulai -->
                <div>
                    <label for="tanggal_mulai" class="block text-sm font-medium text-slate-700 mb-2">
                        Tanggal Mulai <span class="text-red-500">*</span>
                    </label>
                    <input type="date" name="tanggal_mulai" id="tanggal_mulai" value="{{ old('tanggal_mulai', $perawatan->tanggal_mulai->format('Y-m-d')) }}" required class="w-full px-4 py-2.5 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('tanggal_mulai') border-red-500 @enderror">
                    @error('tanggal_mulai')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Buttons -->
            <div class="flex items-center gap-3 pt-6 border-t border-slate-200">
                <button type="submit" class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition-colors shadow-sm">
                    Perbarui
                </button>
                <a href="{{ route('gedung.perawatan.index') }}" class="px-6 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-medium rounded-lg transition-colors">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
