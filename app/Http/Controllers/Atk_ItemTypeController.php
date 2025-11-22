<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class Atk_ItemTypeController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->string('q')->toString();
        $base = DB::table('atk_item_types as t');
        if ($q) {
            $base->where(function ($w) use ($q) {
                $w->where('t.nama', 'like', "%$q%")
                  ->orWhere('t.kode', 'like', "%$q%")
                  ->orWhere('t.keterangan', 'like', "%$q%");
            });
        }
        $types = $base->orderBy('t.nama')->get();
        return view('admin.atk.jenis.index', compact('types','q'));
    }

    public function create()
    {
        return view('admin.atk.jenis.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kode' => ['required','string','max:50','unique:atk_item_types,kode'],
            'nama' => ['required','string','max:255'],
            'keterangan' => ['nullable','string'],
        ]);
        DB::table('atk_item_types')->insert([
            'kode' => $data['kode'],
            'nama' => $data['nama'],
            'keterangan' => $data['keterangan'] ?? null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        return redirect()->route('atk.jenis.index')->with('success', 'Jenis barang ditambahkan');
    }

    public function edit(int $id)
    {
        $type = DB::table('atk_item_types')->where('id', $id)->first();
        abort_unless($type, 404);
        return view('admin.atk.jenis.edit', compact('type'));
    }

    public function update(Request $request, int $id)
    {
        $exists = DB::table('atk_item_types')->where('id', $id)->first();
        abort_unless($exists, 404);
        $data = $request->validate([
            'kode' => ['required','string','max:50','unique:atk_item_types,kode,'.$id],
            'nama' => ['required','string','max:255'],
            'keterangan' => ['nullable','string'],
        ]);
        DB::table('atk_item_types')->where('id', $id)->update([
            'kode' => $data['kode'],
            'nama' => $data['nama'],
            'keterangan' => $data['keterangan'] ?? null,
            'updated_at' => now(),
        ]);
        return redirect()->route('atk.jenis.index')->with('success', 'Jenis barang diperbarui');
    }

    public function destroy(int $id)
    {
        DB::table('atk_item_types')->where('id', $id)->delete();
        return redirect()->route('atk.jenis.index')->with('success', 'Jenis barang dihapus');
    }
}

