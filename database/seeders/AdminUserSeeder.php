<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // Role 1: Administrator (Akses Penuh)
        User::updateOrCreate(
            ['email' => 'admin@wisatajepara.test'],
            [
                'name' => 'Admin Wisata Jepara',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        // Role 2: Petugas Pelayanan (Akses Operasional)
        User::updateOrCreate(
            ['email' => 'petugas@wisatajepara.test'],
            [
                'name' => 'Petugas Pelayanan',
                'password' => Hash::make('password'),
                'role' => 'petugas',
                'email_verified_at' => now(),
            ]
        );
    }
}
