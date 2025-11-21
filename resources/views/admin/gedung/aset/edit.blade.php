@extends('admin.gedung.layouts.app')

@section('title', 'Edit Aset Gedung')

@section('content')
    <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div class="mb-6">
            <div class="flex items-center text-sm text-slate-500 mb-4">
                <a href="{{ route('gedung.aset.index') }}" class="hover:text-blue-600 transition-colors">Pendataan Aset</a>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mx-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
                <span class="text-slate-900 font-medium">Edit Aset</span>
            </div>
            <h1 class="text-2xl font-bold text-slate-900">Edit Aset Gedung</h1>
            <p class="text-slate-500 mt-1">Perbarui informasi aset gedung</p>
        </div>

        <!-- Form Card -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
            <form action="{{ route('gedung.aset.update', $aset) }}" method="POST" enctype="multipart/form-data" class="p-6 md:p-8">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Jenis Aset -->
                    <div>
                        <label for="jenis_aset" class="block text-sm font-semibold text-slate-700 mb-2">
                            Jenis Aset <span class="text-red-500">*</span>
                        </label>
                        <select
                            name="jenis_aset"
                            id="jenis_aset"
                            required
                            class="w-full px-4 py-2.5 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-slate-900"
                        >
                            <option value="">Pilih Jenis Aset</option>
                            <option value="Gedung" {{ old('jenis_aset', $aset->jenis_aset) == 'Gedung' ? 'selected' : '' }}>Gedung</option>
                            <option value="Peralatan dan Mesin" {{ old('jenis_aset', $aset->jenis_aset) == 'Peralatan dan Mesin' ? 'selected' : '' }}>Peralatan dan Mesin</option>
                        </select>
                        @error('jenis_aset')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Lokasi Aset -->
                    <div>
                        <label for="lokasi_aset" class="block text-sm font-semibold text-slate-700 mb-2">
                            Lokasi Aset <span class="text-red-500">*</span>
                        </label>
                        <select
                            name="lokasi_aset"
                            id="lokasi_aset"
                            required
                            class="w-full px-4 py-2.5 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-slate-900"
                        >
                            <option value="">Pilih Lokasi Aset</option>
                            <option value="Ciracas ( pusat )" {{ old('lokasi_aset', $aset->lokasi_aset) == 'Ciracas ( pusat )' ? 'selected' : '' }}>Ciracas ( pusat )</option>
                            <option value="P4" {{ old('lokasi_aset', $aset->lokasi_aset) == 'P4' ? 'selected' : '' }}>P4</option>
                            <option value="Kanper" {{ old('lokasi_aset', $aset->lokasi_aset) == 'Kanper' ? 'selected' : '' }}>Kanper</option>
                        </select>
                        @error('lokasi_aset')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Nama Aset -->
                    <div>
                        <label for="nama_aset" class="block text-sm font-semibold text-slate-700 mb-2">
                            Nama Aset <span class="text-red-500">*</span>
                        </label>
                        <input
                            type="text"
                            name="nama_aset"
                            id="nama_aset"
                            required
                            class="w-full px-4 py-2.5 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-slate-900 placeholder-slate-400"
                            placeholder="Nama lengkap aset"
                            value="{{ old('nama_aset', $aset->nama_aset) }}"
                        >
                        @error('nama_aset')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Kategori -->
                    <div>
                        <label for="kategori" class="block text-sm font-semibold text-slate-700 mb-2">
                            Kategori A/B/C <span class="text-red-500">*</span>
                        </label>
                        <select
                            name="kategori"
                            id="kategori"
                            required
                            class="w-full px-4 py-2.5 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-slate-900"
                        >
                            <option value="">Pilih Kategori</option>
                            <option value="A" {{ old('kategori', $aset->kategori) == 'A' ? 'selected' : '' }}>Kategori A</option>
                            <option value="B" {{ old('kategori', $aset->kategori) == 'B' ? 'selected' : '' }}>Kategori B</option>
                            <option value="C" {{ old('kategori', $aset->kategori) == 'C' ? 'selected' : '' }}>Kategori C</option>
                        </select>
                        @error('kategori')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Merk -->
                    <div>
                        <label for="merk" class="block text-sm font-semibold text-slate-700 mb-2">
                            Merk
                        </label>
                        <input
                            type="text"
                            name="merk"
                            id="merk"
                            class="w-full px-4 py-2.5 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-slate-900 placeholder-slate-400"
                            placeholder="Merk/Brand aset"
                            value="{{ old('merk', $aset->merk) }}"
                        >
                        @error('merk')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Nomor Seri -->
                    <div>
                        <label for="nomor_seri" class="block text-sm font-semibold text-slate-700 mb-2">
                            Nomor Seri
                        </label>
                        <div class="flex gap-2">
                            <input
                                type="text"
                                name="nomor_seri"
                                id="nomor_seri"
                                class="flex-1 px-4 py-2.5 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-slate-900 placeholder-slate-400"
                                placeholder="Serial number"
                                value="{{ old('nomor_seri', $aset->nomor_seri) }}"
                            >
                            <button
                                type="button"
                                onclick="generateSerialNumber()"
                                class="px-4 py-2.5 bg-slate-200 hover:bg-slate-300 text-slate-700 rounded-lg text-sm font-medium transition-colors whitespace-nowrap"
                            >
                                Generate
                            </button>
                        </div>
                        @error('nomor_seri')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Kode BMN -->
                    <div>
                        <label for="kode_bmn" class="block text-sm font-semibold text-slate-700 mb-2">
                            Kode BMN <span class="text-red-500">*</span>
                        </label>
                        <input
                            type="text"
                            name="kode_bmn"
                            id="kode_bmn"
                            required
                            class="w-full px-4 py-2.5 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-slate-900 placeholder-slate-400"
                            placeholder="Kode unik BMN"
                            value="{{ old('kode_bmn', $aset->kode_bmn) }}"
                        >
                        @error('kode_bmn')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Area Penempatan -->
                    <div>
                        <label for="area_penempatan" class="block text-sm font-semibold text-slate-700 mb-2">
                            Area Penempatan <span class="text-red-500">*</span>
                        </label>
                        <input
                            type="text"
                            name="area_penempatan"
                            id="area_penempatan"
                            required
                            class="w-full px-4 py-2.5 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-slate-900 placeholder-slate-400"
                            placeholder="Contoh: Ruang Rapat A"
                            value="{{ old('area_penempatan', $aset->area_penempatan) }}"
                        >
                        @error('area_penempatan')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Tahun Pemasangan -->
                    <div>
                        <label for="tahun_pemasangan" class="block text-sm font-semibold text-slate-700 mb-2">
                            Tahun Pemasangan
                        </label>
                        <input
                            type="number"
                            name="tahun_pemasangan"
                            id="tahun_pemasangan"
                            min="1900"
                            max="{{ date('Y') }}"
                            class="w-full px-4 py-2.5 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-slate-900 placeholder-slate-400"
                            placeholder="{{ date('Y') }}"
                            value="{{ old('tahun_pemasangan', $aset->tahun_pemasangan) }}"
                        >
                        @error('tahun_pemasangan')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Upload Manual Book -->
                    <div>
                        <label for="manual_book" class="block text-sm font-semibold text-slate-700 mb-2">
                            Upload Manual Book (PDF)
                        </label>
                        @if($aset->manual_book)
                            <div class="mb-2 flex items-center gap-2 text-sm text-slate-600">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                <span>File saat ini: </span>
                                <a href="{{ asset('storage/' . $aset->manual_book) }}" target="_blank" class="text-blue-600 hover:underline">Lihat PDF</a>
                            </div>
                        @endif
                        <input
                            type="file"
                            name="manual_book"
                            id="manual_book"
                            accept=".pdf"
                            class="w-full px-4 py-2.5 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-slate-900 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100"
                        >
                        <p class="mt-1 text-xs text-slate-500">Format: PDF, Max: 10MB. Kosongkan jika tidak ingin mengubah.</p>
                        @error('manual_book')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Upload Foto Aset -->
                    <div>
                        <label for="foto_aset" class="block text-sm font-semibold text-slate-700 mb-2">
                            Upload Foto Aset
                        </label>
                        @if($aset->foto_aset)
                            <div class="mb-2">
                                <img src="{{ asset('storage/' . $aset->foto_aset) }}" alt="Foto Aset" class="w-32 h-32 object-cover rounded-lg border border-slate-200">
                            </div>
                        @endif
                        <input
                            type="file"
                            name="foto_aset"
                            id="foto_aset"
                            accept="image/jpeg,image/png,image/jpg"
                            class="w-full px-4 py-2.5 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-slate-900 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100"
                        >
                        <p class="mt-1 text-xs text-slate-500">Format: JPG, PNG, Max: 5MB. Kosongkan jika tidak ingin mengubah.</p>
                        @error('foto_aset')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex items-center justify-end gap-3 mt-8 pt-6 border-t border-slate-200">
                    <a
                        href="{{ route('gedung.aset.index') }}"
                        class="px-6 py-2.5 border border-slate-300 rounded-lg text-sm font-medium text-slate-700 hover:bg-slate-50 transition-colors"
                    >
                        Batal
                    </a>
                    <button
                        type="submit"
                        class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-medium transition-colors shadow-sm"
                    >
                        Perbarui Aset
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

<script>
    function generateSerialNumber() {
        const year = new Date().getFullYear();
        const randomNum = Math.floor(Math.random() * 100000).toString().padStart(5, '0');
        const serialNumber = `AST-${year}-${randomNum}`;
        document.getElementById('nomor_seri').value = serialNumber;
    }
</script>
