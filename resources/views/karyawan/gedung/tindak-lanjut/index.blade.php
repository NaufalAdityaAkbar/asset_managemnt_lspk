@extends('karyawan.gedung.layouts.app')

@section('content')
<div class="min-h-screen bg-gray-900 p-4 sm:p-6 lg:p-8">
    <div class="max-w-4xl mx-auto">
        
        <!-- Header -->
        <div class="mb-8">
            <a href="{{ route('karyawan.gedung.aktivitas.show', $jadwal->id) }}" class="inline-flex items-center text-green-400 hover:text-green-300 mb-4">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
                Kembali ke Detail Aktivitas
            </a>
            
            <h1 class="text-4xl font-bold text-white mb-2">⚠️ Tindakan Lanjutan</h1>
            <p class="text-gray-400 text-lg">Jika checklist gagal → buat tugas perbaikan</p>
        </div>

        <!-- Info Aset -->
        <div class="bg-gray-800 rounded-lg p-6 mb-8 border border-gray-700">
            <h2 class="text-xl font-bold text-white mb-4">📋 Informasi Aktivitas</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <p class="text-gray-400 text-sm">Aset</p>
                    <p class="text-white font-semibold">{{ $jadwal->aktivitasPerawatan->asetGedung->nama_aset }}</p>
                </div>
                <div>
                    <p class="text-gray-400 text-sm">Lokasi</p>
                    <p class="text-white font-semibold">{{ $jadwal->aktivitasPerawatan->asetGedung->lokasi_aset }}</p>
                </div>
                <div>
                    <p class="text-gray-400 text-sm">Aktivitas</p>
                    <p class="text-white font-semibold">{{ $jadwal->aktivitasPerawatan->aktivitas_1 }}</p>
                </div>
                <div>
                    <p class="text-gray-400 text-sm">Status Pekerjaan</p>
                    <span class="inline-block px-3 py-1 rounded-full text-sm font-semibold 
                        @if($jadwal->status === 'pending') bg-yellow-900 text-yellow-200
                        @elseif($jadwal->status === 'proses') bg-blue-900 text-blue-200
                        @else bg-green-900 text-green-200 @endif">
                        {{ ucfirst($jadwal->status) }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Summary Stats -->
        <div class="grid grid-cols-3 gap-4 mb-8">
            <div class="bg-yellow-900 bg-opacity-30 border border-yellow-700 rounded-lg p-4">
                <p class="text-yellow-200 text-sm font-semibold">⏳ Pending</p>
                <p class="text-yellow-100 text-2xl font-bold">{{ $summary['pending'] }}</p>
            </div>
            <div class="bg-blue-900 bg-opacity-30 border border-blue-700 rounded-lg p-4">
                <p class="text-blue-200 text-sm font-semibold">⚙️ Berjalan</p>
                <p class="text-blue-100 text-2xl font-bold">{{ $summary['berjalan'] }}</p>
            </div>
            <div class="bg-green-900 bg-opacity-30 border border-green-700 rounded-lg p-4">
                <p class="text-green-200 text-sm font-semibold">✅ Selesai</p>
                <p class="text-green-100 text-2xl font-bold">{{ $summary['selesai'] }}</p>
            </div>
        </div>

        <!-- Alert Messages -->
        @if ($errors->any())
            <div class="bg-red-900 bg-opacity-30 border border-red-700 rounded-lg p-4 mb-6">
                <h3 class="text-red-200 font-semibold mb-2">❌ Validasi Error</h3>
                <ul class="text-red-100 text-sm space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>• {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('success'))
            <div class="bg-green-900 bg-opacity-30 border border-green-700 rounded-lg p-4 mb-6">
                <p class="text-green-200">{{ session('success') }}</p>
            </div>
        @endif

        @if (session('error'))
            <div class="bg-red-900 bg-opacity-30 border border-red-700 rounded-lg p-4 mb-6">
                <p class="text-red-200">{{ session('error') }}</p>
            </div>
        @endif

        <!-- Form Tambah Tindakan Lanjutan -->
        <div class="bg-gray-800 rounded-lg p-6 mb-8 border border-gray-700">
            <h2 class="text-xl font-bold text-white mb-6">➕ Tambah Tindakan Lanjutan</h2>
            
            <form action="{{ route('karyawan.gedung.tindak-lanjut.store', $jadwal->id) }}" method="POST" class="space-y-6">
                @csrf

                <!-- Input Vendor -->
                <div>
                    <label for="vendor" class="block text-gray-300 font-semibold mb-2">
                        Input vendor <span class="text-red-400">*</span>
                    </label>
                    <input 
                        type="text" 
                        id="vendor" 
                        name="vendor" 
                        placeholder="Nama vendor/kontraktor"
                        value="{{ old('vendor') }}"
                        class="w-full bg-gray-700 border border-gray-600 text-white px-4 py-2 rounded-lg focus:outline-none focus:border-green-500"
                        autocomplete="off"
                        list="vendorList"
                        required>
                    <datalist id="vendorList">
                        <option>PT Maju Jaya Teknik</option>
                        <option>CV Servis Elektrik</option>
                        <option>PT Solusi Teknik Sejahtera</option>
                        <option>CV Terpercaya Maintenance</option>
                        <option>PT Purna Jual Berkualitas</option>
                    </datalist>
                    @error('vendor')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Jenis Perbaikan -->
                <div>
                    <label for="jenis_perbaikan" class="block text-gray-300 font-semibold mb-2">
                        Jenis perbaikan <span class="text-red-400">*</span>
                    </label>
                    <input 
                        type="text" 
                        id="jenis_perbaikan" 
                        name="jenis_perbaikan" 
                        placeholder="Ganti filter, Perbaikan kulkas, dll"
                        value="{{ old('jenis_perbaikan') }}"
                        class="w-full bg-gray-700 border border-gray-600 text-white px-4 py-2 rounded-lg focus:outline-none focus:border-green-500"
                        autocomplete="off"
                        list="jenisList"
                        required>
                    <datalist id="jenisList">
                        <option>Ganti Filter AC</option>
                        <option>Servis Kulkas</option>
                        <option>Perbaikan Lampu</option>
                        <option>Pembersihan Saluran Air</option>
                        <option>Ganti Belt Mesin</option>
                        <option>Servis Kompresor</option>
                        <option>Perbaikan Electrical</option>
                    </datalist>
                    @error('jenis_perbaikan')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Biaya -->
                <div>
                    <label for="biaya" class="block text-gray-300 font-semibold mb-2">
                        Biaya <span class="text-gray-500">(opsional)</span>
                    </label>
                    <div class="flex items-center">
                        <span class="text-gray-400 mr-2">Rp</span>
                        <input 
                            type="number" 
                            id="biaya" 
                            name="biaya" 
                            placeholder="0"
                            step="0.01"
                            value="{{ old('biaya') }}"
                            class="flex-1 bg-gray-700 border border-gray-600 text-white px-4 py-2 rounded-lg focus:outline-none focus:border-green-500">
                    </div>
                    @error('biaya')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Status -->
                <div>
                    <label for="status" class="block text-gray-300 font-semibold mb-2">
                        Status <span class="text-red-400">*</span>
                    </label>
                    <div class="space-y-2">
                        <label class="flex items-center">
                            <input 
                                type="radio" 
                                name="status" 
                                value="pending"
                                {{ old('status') === 'pending' || !old('status') ? 'checked' : '' }}
                                class="mr-3 text-green-500">
                            <span class="text-gray-300">⏳ Pending</span>
                        </label>
                        <label class="flex items-center">
                            <input 
                                type="radio" 
                                name="status" 
                                value="berjalan"
                                {{ old('status') === 'berjalan' ? 'checked' : '' }}
                                class="mr-3 text-green-500">
                            <span class="text-gray-300">⚙️ Berjalan</span>
                        </label>
                        <label class="flex items-center">
                            <input 
                                type="radio" 
                                name="status" 
                                value="selesai"
                                {{ old('status') === 'selesai' ? 'checked' : '' }}
                                class="mr-3 text-green-500">
                            <span class="text-gray-300">✅ Selesai</span>
                        </label>
                    </div>
                    @error('status')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Catatan -->
                <div>
                    <label for="catatan" class="block text-gray-300 font-semibold mb-2">
                        Catatan <span class="text-gray-500">(opsional)</span>
                    </label>
                    <textarea 
                        id="catatan" 
                        name="catatan" 
                        placeholder="Catatan tambahan tentang tindakan lanjutan"
                        rows="4"
                        class="w-full bg-gray-700 border border-gray-600 text-white px-4 py-2 rounded-lg focus:outline-none focus:border-green-500">{{ old('catatan') }}</textarea>
                    @error('catatan')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <button 
                    type="submit" 
                    class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-3 rounded-lg transition">
                    ➕ Tambah Tindakan Lanjutan
                </button>
            </form>
        </div>

        <!-- Daftar Tindakan Lanjutan -->
        <div class="bg-gray-800 rounded-lg p-6 border border-gray-700">
            <h2 class="text-xl font-bold text-white mb-6">📋 Daftar Tindakan Lanjutan</h2>

            @if ($tindakLanjuts->count() > 0)
                <div class="space-y-4">
                    @foreach ($tindakLanjuts as $item)
                        <div class="bg-gray-700 rounded-lg p-4 border-l-4 
                            @if($item->status === 'pending') border-yellow-500
                            @elseif($item->status === 'berjalan') border-blue-500
                            @else border-green-500 @endif">
                            
                            <div class="flex justify-between items-start mb-3">
                                <div class="flex-1">
                                    <h3 class="text-white font-bold text-lg">{{ $item->jenis_perbaikan }}</h3>
                                    <p class="text-gray-300 text-sm">👤 Vendor: <span class="font-semibold">{{ $item->vendor }}</span></p>
                                </div>
                                <span class="px-3 py-1 rounded-full text-sm font-semibold
                                    @if($item->status === 'pending') bg-yellow-900 text-yellow-200
                                    @elseif($item->status === 'berjalan') bg-blue-900 text-blue-200
                                    @else bg-green-900 text-green-200 @endif">
                                    {{ $item->getStatusDisplay() }}
                                </span>
                            </div>

                            @if ($item->biaya)
                                <p class="text-gray-300 mb-2">💰 Biaya: <span class="font-semibold text-white">Rp {{ number_format($item->biaya, 0, ',', '.') }}</span></p>
                            @endif

                            @if ($item->catatan)
                                <div class="mb-3 p-3 bg-gray-600 rounded text-gray-200 text-sm">
                                    📝 {{ $item->catatan }}
                                </div>
                            @endif

                            <div class="flex justify-end gap-2">
                                <button 
                                    type="button"
                                    onclick="editTindakLanjut({{ $item->id }})"
                                    class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm transition">
                                    ✏️ Edit
                                </button>
                                <form 
                                    action="{{ route('karyawan.gedung.tindak-lanjut.destroy', [$jadwal->id, $item->id]) }}" 
                                    method="POST" 
                                    style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button 
                                        type="submit" 
                                        onclick="return confirm('Apakah Anda yakin?')"
                                        class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg text-sm transition">
                                        🗑️ Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="bg-gray-700 rounded-lg p-8 text-center">
                    <p class="text-gray-400 text-lg">📭 Belum ada tindakan lanjutan</p>
                    <p class="text-gray-500 text-sm mt-2">Tambahkan tindakan lanjutan di atas jika ada pekerjaan yang perlu dilanjutkan</p>
                </div>
            @endif
        </div>

    </div>
</div>

<!-- Modal Edit Tindakan Lanjutan -->
<div id="editModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
    <div class="bg-gray-800 rounded-lg p-6 max-w-lg w-full border border-gray-700">
        <h3 class="text-xl font-bold text-white mb-4">✏️ Edit Tindakan Lanjutan</h3>
        
        <form id="editForm" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-gray-300 font-semibold mb-2">Vendor</label>
                <input 
                    type="text" 
                    id="editVendor" 
                    name="vendor" 
                    class="w-full bg-gray-700 border border-gray-600 text-white px-4 py-2 rounded-lg focus:outline-none focus:border-green-500"
                    required>
            </div>

            <div>
                <label class="block text-gray-300 font-semibold mb-2">Jenis Perbaikan</label>
                <input 
                    type="text" 
                    id="editJenisPerbaikan" 
                    name="jenis_perbaikan" 
                    class="w-full bg-gray-700 border border-gray-600 text-white px-4 py-2 rounded-lg focus:outline-none focus:border-green-500"
                    required>
            </div>

            <div>
                <label class="block text-gray-300 font-semibold mb-2">Biaya</label>
                <input 
                    type="number" 
                    id="editBiaya" 
                    name="biaya" 
                    step="0.01"
                    class="w-full bg-gray-700 border border-gray-600 text-white px-4 py-2 rounded-lg focus:outline-none focus:border-green-500">
            </div>

            <div>
                <label class="block text-gray-300 font-semibold mb-2">Status</label>
                <select 
                    id="editStatus" 
                    name="status" 
                    class="w-full bg-gray-700 border border-gray-600 text-white px-4 py-2 rounded-lg focus:outline-none focus:border-green-500"
                    required>
                    <option value="pending">⏳ Pending</option>
                    <option value="berjalan">⚙️ Berjalan</option>
                    <option value="selesai">✅ Selesai</option>
                </select>
            </div>

            <div>
                <label class="block text-gray-300 font-semibold mb-2">Catatan</label>
                <textarea 
                    id="editCatatan" 
                    name="catatan" 
                    rows="3"
                    class="w-full bg-gray-700 border border-gray-600 text-white px-4 py-2 rounded-lg focus:outline-none focus:border-green-500"></textarea>
            </div>

            <div class="flex justify-end gap-2">
                <button 
                    type="button" 
                    onclick="closeEditModal()"
                    class="px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded-lg">
                    ❌ Batal
                </button>
                <button 
                    type="submit" 
                    class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg">
                    ✅ Simpan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function editTindakLanjut(id) {
        const modal = document.getElementById('editModal');
        const form = document.getElementById('editForm');
        
        // Fetch data
        fetch(`{{ route('karyawan.gedung.tindak-lanjut.edit', $jadwal->id) }}/${id}`)
            .then(response => response.json())
            .then(data => {
                document.getElementById('editVendor').value = data.vendor;
                document.getElementById('editJenisPerbaikan').value = data.jenis_perbaikan;
                document.getElementById('editBiaya').value = data.biaya || '';
                document.getElementById('editStatus').value = data.status;
                document.getElementById('editCatatan').value = data.catatan || '';
                
                form.action = `{{ route('karyawan.gedung.tindak-lanjut.update', $jadwal->id) }}/${id}`;
                modal.classList.remove('hidden');
            });
    }

    function closeEditModal() {
        document.getElementById('editModal').classList.add('hidden');
    }

    // Close modal when clicking outside
    document.getElementById('editModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeEditModal();
        }
    });
</script>

@endsection
