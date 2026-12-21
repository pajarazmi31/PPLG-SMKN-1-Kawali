<?php

namespace Database\Seeders;

use App\Models\Kelas;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Data awal Kelas
        $daftarKelas = [
            'XI RPL 1',
            'XI RPL 2',
        ];

        foreach ($daftarKelas as $namaKelas) {
            Kelas::firstOrCreate(['nama' => $namaKelas]);
        }

        // Admin
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'nama' => 'Administrator',
                'password' => Hash::make('admin'),
                'role' => 'admin',
                'kelas' => null,
                'is_default_password' => 1,
            ]
        );

        // Siswa
        $siswas = [
            ['username' => '2324001', 'nama' => 'Dimas', 'kelas' => 'XI RPL 1', 'password' => '1'],
            ['username' => '2324002', 'nama' => 'Yoga', 'kelas' => 'XI RPL 1', 'password' => '2'],
            ['username' => '2324003', 'nama' => 'Salsabila', 'kelas' => 'XI RPL 1', 'password' => '3'],
            ['username' => '2324004', 'nama' => 'Alfin', 'kelas' => 'XI RPL 2', 'password' => '4'],
            ['username' => '2324005', 'nama' => 'Wulan', 'kelas' => 'XI RPL 2', 'password' => '5'],
            ['username' => '2324006', 'nama' => 'Alis', 'kelas' => 'XI RPL 2', 'password' => '6'],
        ];

        foreach ($siswas as $siswa) {
            User::updateOrCreate(
                ['username' => $siswa['username']],
                [
                    'nama' => $siswa['nama'],
                    'password' => Hash::make($siswa['password']),
                    'role' => 'siswa',
                    'kelas' => $siswa['kelas'] ?? null,
                    'is_default_password' => 1,
                ]
            );
        }
    }
}