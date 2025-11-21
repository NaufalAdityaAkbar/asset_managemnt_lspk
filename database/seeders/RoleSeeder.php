<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // create roles
        $roleSuperAdmin = Role::create(['name' => 'superadmin']);
        Role::create(['name' => 'admin-gedung']);
        Role::create(['name' => 'admin-atk']);
        Role::create(['name' => 'admin-bmn']);

        // create demo user
        $user = User::factory()->create([
            'name' => 'Super Admin',
            'email' => 'superadmin@gmail.com',
            'password' => Hash::make('123'), // password default
        ]);

        $user->assignRole($roleSuperAdmin);
    }
}
