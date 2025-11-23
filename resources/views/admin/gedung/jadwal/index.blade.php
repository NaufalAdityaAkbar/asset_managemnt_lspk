@extends('admin.gedung.layouts.app')

@section('title', 'Jadwal Aktivitas')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Page Header -->
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Jadwal Aktivitas</h1>
        <a href="{{ route('gedung.jadwal.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
            + Tambah Jadwal
        </a>
    </div>

    <!-- Success Alert -->
    @if(session('success'))
        <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg">
            <p class="text-green-700 font-semibold">{{ session('success') }}</p>
        </div>
    @endif

    <!-- Filter -->
    <div class="bg-white rounded-lg shadow mb-6 p-4">
        <form method="GET" action="{{ route('gedung.jadwal.index') }}" class="flex gap-4">
            <div class="flex-1">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Status</label>
                <select name="status" class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                    <option value="">- Semua -</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="proses" {{ request('status') == 'proses' ? 'selected' : '' }}>Proses</option>
                    <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                </select>
            </div>
            <div class="flex-1">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Aktivitas</label>
                <input type="text" name="aktivitas" placeholder="Cari aktivitas..." value="{{ request('aktivitas') }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg">
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="px-4 py-2 bg-gray-700 text-white rounded-lg hover:bg-gray-800">Filter</button>
                <a href="{{ route('gedung.jadwal.index') }}" class="px-4 py-2 bg-gray-400 text-white rounded-lg hover:bg-gray-500">Reset</a>
            </div>
        </form>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Aktivitas</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Aset Gedung</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Jadwal</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Jatuh Tempo</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Status</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($jadwals as $jadwal)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 text-sm text-gray-900">{{ $jadwal->aktivitasPerawatan->aktivitas_1 }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">
                            {{ $jadwal->aktivitasPerawatan->asetGedung->nama_aset ?? 'N/A' }}
                            <br><span class="text-xs text-gray-500">{{ $jadwal->aktivitasPerawatan->asetGedung->lokasi_aset ?? '' }}</span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $jadwal->tanggal_jadwal->format('d M Y') }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $jadwal->tanggal_jatuh_tempo->format('d M Y') }}</td>
                        <td class="px-6 py-4 text-sm">
                            <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold
                                @if($jadwal->status === 'pending') bg-yellow-100 text-yellow-800
                                @elseif($jadwal->status === 'proses') bg-blue-100 text-blue-800
                                @else bg-green-100 text-green-800 @endif">
                                {{ ucfirst($jadwal->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm space-x-2 flex">
                            <a href="{{ route('gedung.jadwal.edit', $jadwal) }}" class="text-blue-600 hover:text-blue-800 font-semibold">Edit</a>
                            <form method="POST" action="{{ route('gedung.jadwal.destroy', $jadwal) }}" class="inline-block" onsubmit="return confirm('Hapus jadwal ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800 font-semibold">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                            Tidak ada jadwal aktivitas
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <!-- Pagination -->
        @if($jadwals->hasPages())
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $jadwals->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
