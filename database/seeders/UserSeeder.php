<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin Perpus',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        // Guru
        User::updateOrCreate(
            ['email' => 'guru@example.com'],
            [
                'name' => 'Guru Perpus',
                'password' => Hash::make('password'),
                'role' => 'guru',
            ]
        );

        // Siswa
        User::updateOrCreate(
            ['email' => 'siswa@example.com'],
            [
                'name' => 'Siswa Perpus',
                'password' => Hash::make('password'),
                'role' => 'siswa',
            ]
        );
    }
}
