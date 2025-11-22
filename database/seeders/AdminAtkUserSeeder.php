<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class AdminAtkUserSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::firstOrCreate(
            ['email' => 'atk@gmail.com'],
            [
                'name' => 'Admin ATK',
                'password' => bcrypt('password'),
            ]
        );

        if (!$user->hasRole('admin-atk')) {
            $user->assignRole('admin-atk');
        }
    }
}

