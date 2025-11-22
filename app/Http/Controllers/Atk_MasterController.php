<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class Atk_MasterController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->string('q')->toString();
        $base = DB::table('atk_items as i');
        if ($q) {
            $base->where(function ($w) use ($q) {
                $w->where('i.nama', 'like', "%$q%")
                  ->orWhere('i.kode_barang', 'like', "%$q%")
                  ->orWhere('i.satuan', 'like', "%$q%")
                  ->orWhere('t.nama', 'like', "%$q%");
            });
        }
        $items = $base->leftJoin('atk_item_types as t', 't.id', '=', 'i.jenis_id')
            ->leftJoin(DB::raw('(select item_id, sum(case when tipe="masuk" then jumlah else 0 end) as masuk, sum(case when tipe="keluar" then jumlah else 0 end) as keluar from atk_stock_movements group by item_id) m'), 'm.item_id', '=', 'i.id')
            ->select('i.*', 't.nama as type_name', DB::raw('coalesce(m.masuk,0) as masuk'), DB::raw('coalesce(m.keluar,0) as keluar'), DB::raw('coalesce(m.masuk,0)-coalesce(m.keluar,0) as stock_akhir'))
            ->orderBy('i.nama')
            ->get();
        return view('admin.atk.master.index', compact('items', 'q'));
    }

    public function create()
    {
        $types = DB::table('atk_item_types')->orderBy('nama')->get();
        return view('admin.atk.master.create', compact('types'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kode_barang' => ['required','string','max:255','unique:atk_items,kode_barang'],
            'nama' => ['required','string','max:255'],
            'jenis_id' => ['required','exists:atk_item_types,id'],
            'satuan' => ['required','string','max:100'],
            'lokasi_rak' => ['nullable','string','max:255'],
            'keterangan' => ['nullable','string'],
            'stock_awal' => ['nullable','integer','min:0'],
        ]);
        $id = DB::table('atk_items')->insertGetId([
            'kode_barang' => $data['kode_barang'],
            'nama' => $data['nama'],
            'jenis_id' => $data['jenis_id'],
            'satuan' => $data['satuan'],
            'lokasi_rak' => $data['lokasi_rak'] ?? null,
            'gambar' => null,
            'keterangan' => $data['keterangan'] ?? null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $awal = $data['stock_awal'] ?? 0;
        if ($awal > 0) {
            DB::table('atk_stock_movements')->insert([
                'item_id' => $id,
                'tipe' => 'masuk',
                'jumlah' => $awal,
                'sumber' => 'manual',
                'referensi_type' => null,
                'referensi_id' => null,
                'tanggal' => now(),
                'lampiran' => null,
                'keterangan' => 'stock awal',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
        return redirect()->route('atk.master.index')->with('success', 'Barang berhasil ditambahkan');
    }

    public function edit(int $id)
    {
        $item = DB::table('atk_items')->where('id', $id)->first();
        abort_unless($item, 404);
        $types = DB::table('atk_item_types')->orderBy('nama')->get();
        return view('admin.atk.master.edit', compact('item','types'));
    }

    public function update(Request $request, int $id)
    {
        $exists = DB::table('atk_items')->where('id', $id)->first();
        abort_unless($exists, 404);
        $data = $request->validate([
            'kode_barang' => ['required','string','max:255','unique:atk_items,kode_barang,'.$id],
            'nama' => ['required','string','max:255'],
            'jenis_id' => ['required','exists:atk_item_types,id'],
            'satuan' => ['required','string','max:100'],
            'lokasi_rak' => ['nullable','string','max:255'],
            'keterangan' => ['nullable','string'],
        ]);
        DB::table('atk_items')->where('id', $id)->update([
            'kode_barang' => $data['kode_barang'],
            'nama' => $data['nama'],
            'jenis_id' => $data['jenis_id'],
            'satuan' => $data['satuan'],
            'lokasi_rak' => $data['lokasi_rak'] ?? null,
            'keterangan' => $data['keterangan'] ?? null,
            'updated_at' => now(),
        ]);
        return redirect()->route('atk.master.index')->with('success', 'Barang berhasil diperbarui');
    }

    public function destroy(int $id)
    {
        DB::table('atk_items')->where('id', $id)->delete();
        return redirect()->route('atk.master.index')->with('success', 'Barang dihapus');
    }
}
