@extends('admin.gedung.layouts.app')

@section('title', 'Pendataan Aset Gedung')

@section('content')
    <div class="mb-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Pendataan Aset Gedung</h1>
                <p class="text-slate-500 mt-1">Kelola data aset gedung LPSK</p>
            </div>
            <a href="{{ route('gedung.aset.create') }}" class="px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition-colors shadow-sm flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Tambah Aset
            </a>
        </div>
    </div>

    <!-- Filter Section -->
    {{-- <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-4 mb-6">
        <form method="GET" action="{{ route('gedung.aset.index') }}" class="flex flex-wrap items-end gap-4">
            <div class="flex-1 min-w-[200px]">
                <label for="lokasi" class="block text-sm font-medium text-slate-700 mb-2">Lokasi</label>
                <select name="lokasi" id="lokasi" class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm">
                    <option value="">Semua Lokasi</option>
                    @foreach($locations as $location)
                        <option value="{{ $location }}" {{ request('lokasi') == $location ? 'selected' : '' }}>
                            {{ $location }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex-1 min-w-[200px]">
                <label for="kategori" class="block text-sm font-medium text-slate-700 mb-2">Kategori</label>
                <select name="kategori" id="kategori" class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category }}" {{ request('kategori') == $category ? 'selected' : '' }}>
                            Kategori {{ $category }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex gap-2">
                <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition-colors shadow-sm flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                    </svg>
                    Filter
                </button>
                <a href="{{ route('gedung.aset.index') }}" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-medium rounded-lg transition-colors flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                    </svg>
                    Reset
                </a>
            </div>
        </form>
    </div> --}}

    <!-- Table -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full" id="asetTable">
                <thead class="bg-slate-50 border-b border-slate-200">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Kode BMN</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Nama Aset</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Jenis</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Lokasi</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Kategori</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-slate-600 uppercase tracking-wider">Aksi</th>
                    </tr>
                    <!-- Filter Row -->
                    <tr class="bg-white">
                        <th class="px-6 py-2">
                            <input type="text" id="filterKodeBmn" placeholder="Filter Kode BMN..." class="w-full px-3 py-1.5 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </th>
                        <th class="px-6 py-2">
                            <input type="text" id="filterNamaAset" placeholder="Filter Nama Aset..." class="w-full px-3 py-1.5 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </th>
                        <th class="px-6 py-2">
                            <input type="text" id="filterJenis" placeholder="Filter Jenis..." class="w-full px-3 py-1.5 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </th>
                        <th class="px-6 py-2">
                            <input type="text" id="filterLokasi" placeholder="Filter Lokasi..." class="w-full px-3 py-1.5 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </th>
                        <th class="px-6 py-2">
                            <input type="text" id="filterKategori" placeholder="Filter Kategori..." class="w-full px-3 py-1.5 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </th>
                        <th class="px-6 py-2"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200" id="asetTableBody">
                    @forelse($asets as $aset)
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="px-6 py-4 text-sm font-medium text-slate-900">{{ $aset->kode_bmn }}</td>
                            <td class="px-6 py-4">
                                <div class="text-sm font-medium text-slate-900">{{ $aset->nama_aset }}</div>
                                <div class="text-xs text-slate-500">{{ $aset->merk }}</div>
                            </td>
                            <td class="px-6 py-4 text-sm text-slate-600">{{ $aset->jenis_aset }}</td>
                            <td class="px-6 py-4 text-sm text-slate-600">{{ $aset->lokasi_aset }}</td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-1 text-xs font-medium rounded-full 
                                    {{ $aset->kategori == 'A' ? 'bg-green-100 text-green-700' : '' }}
                                    {{ $aset->kategori == 'B' ? 'bg-yellow-100 text-yellow-700' : '' }}
                                    {{ $aset->kategori == 'C' ? 'bg-red-100 text-red-700' : '' }}">
                                    Kategori {{ $aset->kategori }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    @if($aset->manual_book)
                                        <a href="{{ asset('storage/' . $aset->manual_book) }}" target="_blank" class="p-1.5 text-green-600 hover:bg-green-50 rounded transition-colors" title="Lihat Manual Book">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                            </svg>
                                        </a>
                                    @endif
                                    <a href="{{ route('gedung.aset.edit', $aset) }}" class="p-1.5 text-blue-600 hover:bg-blue-50 rounded transition-colors" title="Edit">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </a>
                                    <form action="{{ route('gedung.aset.destroy', $aset) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus aset ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 text-red-600 hover:bg-red-50 rounded transition-colors" title="Hapus">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-16 h-16 text-slate-300 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                                    </svg>
                                    <p class="text-slate-500 font-medium">Belum ada data aset</p>
                                    <p class="text-slate-400 text-sm mt-1">Klik tombol "Tambah Aset" untuk menambahkan data</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($asets->hasPages())
            <div class="px-6 py-4 border-t border-slate-200">
                {{ $asets->links() }}
            </div>
        @endif
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Get all filter inputs
    const filterKodeBmn = document.getElementById('filterKodeBmn');
    const filterNamaAset = document.getElementById('filterNamaAset');
    const filterJenis = document.getElementById('filterJenis');
    const filterLokasi = document.getElementById('filterLokasi');
    const filterKategori = document.getElementById('filterKategori');
    
    const tableBody = document.getElementById('asetTableBody');
    const rows = tableBody.getElementsByTagName('tr');
    
    // Function to filter table
    function filterTable() {
        const kodeBmnValue = filterKodeBmn.value.toLowerCase();
        const namaAsetValue = filterNamaAset.value.toLowerCase();
        const jenisValue = filterJenis.value.toLowerCase();
        const lokasiValue = filterLokasi.value.toLowerCase();
        const kategoriValue = filterKategori.value.toLowerCase();
        
        let visibleCount = 0;
        
        for (let i = 0; i < rows.length; i++) {
            const row = rows[i];
            const cells = row.getElementsByTagName('td');
            
            // Skip empty state row
            if (cells.length === 0 || cells[0].getAttribute('colspan')) {
                continue;
            }
            
            // Get cell values
            const kodeBmn = cells[0].textContent.toLowerCase();
            const namaAset = cells[1].textContent.toLowerCase();
            const jenis = cells[2].textContent.toLowerCase();
            const lokasi = cells[3].textContent.toLowerCase();
            const kategori = cells[4].textContent.toLowerCase();
            
            // Check if row matches all filters
            const matchesKodeBmn = kodeBmn.includes(kodeBmnValue);
            const matchesNamaAset = namaAset.includes(namaAsetValue);
            const matchesJenis = jenis.includes(jenisValue);
            const matchesLokasi = lokasi.includes(lokasiValue);
            const matchesKategori = kategori.includes(kategoriValue);
            
            // Show/hide row based on all filters
            if (matchesKodeBmn && matchesNamaAset && matchesJenis && matchesLokasi && matchesKategori) {
                row.style.display = '';
                visibleCount++;
            } else {
                row.style.display = 'none';
            }
        }
        
        // Show/hide empty state
        updateEmptyState(visibleCount);
    }
    
    // Function to update empty state
    function updateEmptyState(visibleCount) {
        let emptyRow = tableBody.querySelector('tr td[colspan]')?.parentElement;
        
        if (visibleCount === 0) {
            // Show empty state if no rows visible
            if (!emptyRow) {
                emptyRow = document.createElement('tr');
                emptyRow.innerHTML = `
                    <td colspan="6" class="px-6 py-12 text-center">
                        <div class="flex flex-col items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-16 h-16 text-slate-300 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                            <p class="text-slate-500 font-medium">Tidak ada data yang sesuai dengan filter</p>
                            <p class="text-slate-400 text-sm mt-1">Coba ubah kata kunci pencarian Anda</p>
                        </div>
                    </td>
                `;
                tableBody.appendChild(emptyRow);
            }
            emptyRow.style.display = '';
        } else {
            // Hide empty state if rows are visible
            if (emptyRow) {
                emptyRow.style.display = 'none';
            }
        }
    }
    
    // Add event listeners to all filter inputs
    filterKodeBmn.addEventListener('input', filterTable);
    filterNamaAset.addEventListener('input', filterTable);
    filterJenis.addEventListener('input', filterTable);
    filterLokasi.addEventListener('input', filterTable);
    filterKategori.addEventListener('input', filterTable);
    
    // Add clear button functionality for each input
    [filterKodeBmn, filterNamaAset, filterJenis, filterLokasi, filterKategori].forEach(input => {
        input.addEventListener('keyup', function(e) {
            if (e.key === 'Escape') {
                this.value = '';
                filterTable();
            }
        });
    });
});
</script>
@endpush
