<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement("ALTER TABLE absensi MODIFY jenis_absen ENUM('Hadir','Pulang','Keterangan') NOT NULL DEFAULT 'Hadir'");
        DB::statement("ALTER TABLE absensi MODIFY status ENUM('Hadir','Terlambat','Sakit','Izin','Tidak Hadir') NULL");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE absensi MODIFY jenis_absen ENUM('Hadir','Pulang') NOT NULL DEFAULT 'Hadir'");
        DB::statement("ALTER TABLE absensi MODIFY status ENUM('Hadir','Terlambat','Tidak Hadir') NULL");
    }
};
