<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Facility;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'nim_nip' => '2320506024',
            'name' => 'Ridho Diaz',
            'email' => 'ridho@kampus.ac.id',
            'password' => Hash::make('password123'),
            'role' => 'pelapor',
        ]);

        User::create([
            'nim_nip' => 'SRP001',
            'name' => 'Petugas Sarpras',
            'email' => 'sarpras@kampus.ac.id',
            'password' => Hash::make('password123'),
            'role' => 'petugas_sarpras',
        ]);

        User::create([
            'nim_nip' => 'KBG001',
            'name' => 'Kabag Sarpras',
            'email' => 'kabag@kampus.ac.id',
            'password' => Hash::make('password123'),
            'role' => 'kabag_sarpras',
        ]);

        Facility::create([
            'code' => 'GD-A-204',
            'name' => 'Gedung Kuliah Utama - Ruang 204',
            'is_vital' => true,
        ]);

        Facility::create([
            'code' => 'GD-B-101',
            'name' => 'Gedung Administrasi - Lobby',
            'is_vital' => false,
        ]);
    }
}