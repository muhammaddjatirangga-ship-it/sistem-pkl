<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun Admin
        User::create([
            'name' => 'Administrator',
            'username' => 'admin',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'kelompok' => null,
        ]);

        // Akun PM (Pembimbing)
        User::create([
            'name' => 'PM Mitra Inovasi',
            'username' => 'pm',
            'password' => Hash::make('password123'),
            'role' => 'pembimbing',
            'kelompok' => null,
        ]);

        // Akun Programmer
        User::create([
            'name' => 'Programmer Mitra Inovasi',
            'username' => 'programmer',
            'password' => Hash::make('password123'),
            'role' => 'programmer',
            'kelompok' => null,
        ]);

        // Akun Siswa
        User::create([
            'name' => 'Muhammad Djati Rangga',
            'username' => 'rangga',
            'password' => Hash::make('password123'),
            'role' => 'siswa',
            'kelompok' => 'Kelompok 1',
        ]);

        User::create([
            'name' => 'Akmal Fauzi',
            'username' => 'akmal',
            'password' => Hash::make('password123'),
            'role' => 'siswa',
            'kelompok' => 'Kelompok 1',
        ]);

        User::create([
            'name' => 'Fakih Al Fahri',
            'username' => 'fakih',
            'password' => Hash::make('password123'),
            'role' => 'siswa',
            'kelompok' => 'Kelompok 2',
        ]);

        User::create([
            'name' => 'Muhammad Hafidz Yusuf',
            'username' => 'hafidz',
            'password' => Hash::make('password123'),
            'role' => 'siswa',
            'kelompok' => 'Kelompok 2',
        ]);

        $this->call(FeatureSeeder::class);
    }
}
