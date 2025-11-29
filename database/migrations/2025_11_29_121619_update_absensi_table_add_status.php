<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('absensi', function (Blueprint $table) {
            $table->enum('jenis_absen', ['Hadir', 'Pulang'])->default('Hadir')->after('waktu_absen');
            $table->enum('status', ['Hadir', 'Terlambat', 'Tidak Hadir'])->nullable()->after('jenis_absen');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('absensi', function (Blueprint $table) {
            $table->dropColumn(['jenis_absen', 'status']);
        });
    }
};
