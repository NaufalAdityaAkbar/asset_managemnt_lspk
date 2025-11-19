<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $roles = [
            'super-admin',
            'admin-gedung',
            'admin-atk',
            'admin-bmn',
            'pegawai'
        ];

        foreach ($roles as $r) {
            \Spatie\Permission\Models\Role::create(['name' => $r]);
        }
    }
}
