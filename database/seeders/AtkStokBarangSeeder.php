<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AtkStokBarangSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            ['kode' => 'A', 'nama' => 'A'],
            ['kode' => 'B', 'nama' => 'B'],
            ['kode' => 'C', 'nama' => 'C'],
        ];
        foreach ($types as $t) {
            DB::table('atk_item_types')->updateOrInsert(
                ['kode' => $t['kode']],
                [
                    'nama' => $t['nama'],
                    'keterangan' => null,
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }

        $items = [
            ['kode_barang' => '1010301001000001', 'nama' => 'Ballpoint Balliner', 'satuan' => 'Buah'],
            ['kode_barang' => '1010301001000003', 'nama' => 'Pensil', 'satuan' => 'Buah'],
            ['kode_barang' => '1010301001000004', 'nama' => 'Spidol White Board hitam', 'satuan' => 'Buah'],
            ['kode_barang' => '1010301001000005', 'nama' => 'Spidol White Board Warna', 'satuan' => 'Buah'],
            ['kode_barang' => '1010301001000006', 'nama' => 'Spidol Permanent', 'satuan' => 'Buah'],
            ['kode_barang' => '1010301001000008', 'nama' => 'Post It 654', 'satuan' => 'Buah'],
            ['kode_barang' => '1010301001000010', 'nama' => 'Post It Mark N Note', 'satuan' => 'Buah'],
        ];

        foreach ($items as $item) {
            $jenisId = DB::table('atk_item_types')->where('kode', 'A')->value('id');
            DB::table('atk_items')->updateOrInsert(
                ['kode_barang' => $item['kode_barang']],
                [
                    'nama' => $item['nama'],
                    'jenis_id' => $jenisId,
                    'satuan' => $item['satuan'],
                    'lokasi_rak' => null,
                    'gambar' => null,
                    'keterangan' => null,
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );

            $itemId = DB::table('atk_items')
                ->where('kode_barang', $item['kode_barang'])
                ->value('id');

            DB::table('atk_stock_movements')->updateOrInsert(
                [
                    'item_id' => $itemId,
                    'tipe' => 'masuk',
                    'keterangan' => 'seed: initial stock',
                ],
                [
                    'jumlah' => 50,
                    'sumber' => 'manual',
                    'referensi_type' => null,
                    'referensi_id' => null,
                    'tanggal' => now(),
                    'lampiran' => null,
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }
    }
}
