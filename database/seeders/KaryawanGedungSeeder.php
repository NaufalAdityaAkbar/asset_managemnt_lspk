<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;

class KaryawanGedungSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create karyawan-gedung role if not exists
        $role = Role::firstOrCreate(['name' => 'karyawan-gedung']);

        // Create karyawan user
        $karyawan = User::firstOrCreate(
            ['email' => 'karyawan@lpsk.go.id'],
            [
                'name' => 'Karyawan Gedung',
                'password' => bcrypt('password123'),
            ]
        );

        // Assign role
        if (!$karyawan->hasRole('karyawan-gedung')) {
            $karyawan->assignRole('karyawan-gedung');
        }

        $this->command->info('✓ Karyawan Gedung user created successfully!');
        $this->command->info('  Email: karyawan@lpsk.go.id');
        $this->command->info('  Password: password123');
    }
}
