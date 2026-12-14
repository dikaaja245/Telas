<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->delete();

        User::create([
            'name' => 'Admin Sarpras',
            'identifier_number' => 'ADM001',
            'email' => 'admin@telas.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Guru Telkom',
            'identifier_number' => 'GUR001',
            'email' => 'guru@telas.com',
            'kelas' => '-',
            'jurusan' => 'Teknik Komputer & Jaringan',
            'password' => Hash::make('password'),
            'role' => 'guru',
        ]);

        User::create([
            'name' => 'Siswa Telkom',
            'identifier_number' => 'SIS001',
            'email' => 'siswa@telas.com',
            'kelas' => 'XII TKJ 1',
            'jurusan' => 'Teknik Komputer & Jaringan',
            'password' => Hash::make('password'),
            'role' => 'siswa',
        ]);

        User::create([
            'name' => 'Kepala Jurusan',
            'identifier_number' => 'KAJ001',
            'email' => 'kajur@telas.com',
            'password' => Hash::make('password'),
            'role' => 'kajur',
        ]);
    }
}
