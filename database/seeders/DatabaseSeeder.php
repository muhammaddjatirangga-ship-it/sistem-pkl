<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Muhammad Djati Rangga',
            'username' => 'rangga',
            'password' => Hash::make('password123'),
            'role' => 'siswa',
        ]);

        User::create([
            'name' => 'Akmal Fauzi',
            'username' => 'akmal',
            'password' => Hash::make('password123'),
            'role' => 'siswa',
        ]);

        User::create([
            'name' => 'Fakih Al Fahri',
            'username' => 'fakih',
            'password' => Hash::make('password123'),
            'role' => 'siswa',
        ]);

        User::create([
            'name' => 'Muhammad Hafidz Yusuf',
            'username' => 'hafidz',
            'password' => Hash::make('password123'),
            'role' => 'siswa',
        ]);
    }
}