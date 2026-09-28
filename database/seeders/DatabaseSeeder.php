<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Muhammad Djati Rangga',
            'username' => 'rangga',
            'password' => 'password123',
            'role' => 'siswa',
        ]);

        User::create([
            'name' => 'Akmal Fauzi',
            'username' => 'akmal',
            'password' => 'password123',
            'role' => 'siswa',
        ]);

        User::create([
            'name' => 'Fakih Al Fahri',
            'username' => 'fakih',
            'password' => 'password123',
            'role' => 'siswa',
        ]);

        User::create([
            'name' => 'Muhammad Hafidz Yusuf',
            'username' => 'hafidz',
            'password' => 'password123',
            'role' => 'siswa',
        ]);
    }
}