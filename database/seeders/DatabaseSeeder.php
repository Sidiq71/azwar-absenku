<?php

namespace Database\Seeders;

use App\Models\Bidang;
use App\Models\Karyawan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Buat beberapa bidang
        $bidang1 = Bidang::create(['nama_bidang' => 'Information Technology']);
        $bidang2 = Bidang::create(['nama_bidang' => 'Keuangan']);
        $bidang3 = Bidang::create(['nama_bidang' => 'Sumber Daya Manusia']);
        $bidang4 = Bidang::create(['nama_bidang' => 'Administrasi']);

        // Buat admin user
        Karyawan::create([
            'nama' => 'Admin Diskominfo',
            'email' => 'admin@diskominfo.local',
            'nip' => '19800101202001001',
            'jabatan' => 'Administrator Sistem',
            'password' => Hash::make('password123'),
            'foto' => null,
            'bidang_id' => $bidang1->id,
            'role' => 'admin',
        ]);

        // Buat beberapa user karyawan untuk testing
        Karyawan::create([
            'nama' => 'Budi Santoso',
            'email' => 'budi@diskominfo.local',
            'nip' => '19850515202001002',
            'jabatan' => 'Senior Developer',
            'password' => Hash::make('password123'),
            'foto' => null,
            'bidang_id' => $bidang1->id,
            'role' => 'user',
        ]);

        Karyawan::create([
            'nama' => 'Siti Nurhaliza',
            'email' => 'siti@diskominfo.local',
            'nip' => '19900320202001003',
            'jabatan' => 'Kepala Bagian Keuangan',
            'password' => Hash::make('password123'),
            'foto' => null,
            'bidang_id' => $bidang2->id,
            'role' => 'user',
        ]);

        Karyawan::create([
            'nama' => 'Ahmad Rahman',
            'email' => 'ahmad@diskominfo.local',
            'nip' => '19870812202001004',
            'jabatan' => 'Staff HR',
            'password' => Hash::make('password123'),
            'foto' => null,
            'bidang_id' => $bidang3->id,
            'role' => 'user',
        ]);

        Karyawan::create([
            'nama' => 'Diana Wijaya',
            'email' => 'diana@diskominfo.local',
            'nip' => '19920606202001005',
            'jabatan' => 'Staff Administrasi',
            'password' => Hash::make('password123'),
            'foto' => null,
            'bidang_id' => $bidang4->id,
            'role' => 'user',
        ]);
    }
}
