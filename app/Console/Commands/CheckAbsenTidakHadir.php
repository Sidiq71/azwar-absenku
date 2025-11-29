<?php

namespace App\Console\Commands;

use App\Models\Absensi;
use App\Models\Karyawan;
use Carbon\Carbon;
use Illuminate\Console\Command;

class CheckAbsenTidakHadir extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:check-absen-tidak-hadir';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Buat record otomatis "Tidak Hadir" untuk karyawan yang belum absen hadir sampai jam 17:00 WIB';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // Ambil semua karyawan dengan role 'user'
        $allKaryawan = Karyawan::where('role', 'user')->pluck('id');

        // Cek karyawan yang belum absen hadir hari ini
        $karyawanBelumAbsen = $allKaryawan->filter(function ($id) {
            return !Absensi::where('karyawan_id', $id)
                ->whereDate('waktu_absen', today())
                ->where('jenis_absen', 'Hadir')
                ->exists();
        });

        // Buat record "Tidak Hadir" untuk karyawan yang belum absen
        foreach ($karyawanBelumAbsen as $karyawanId) {
            // Cek jika sudah ada record "Tidak Hadir" untuk hari ini
            $sudahAdaTidakHadir = Absensi::where('karyawan_id', $karyawanId)
                ->whereDate('waktu_absen', today())
                ->where('jenis_absen', 'Hadir')
                ->where('status', 'Tidak Hadir')
                ->exists();

            if (!$sudahAdaTidakHadir) {
                Absensi::create([
                    'karyawan_id' => $karyawanId,
                    'waktu_absen' => null,
                    'jenis_absen' => 'Hadir',
                    'status' => 'Tidak Hadir',
                ]);

                $karyawan = Karyawan::find($karyawanId);
                $this->info("Record 'Tidak Hadir' dibuat untuk: {$karyawan->nama}");
            }
        }

        $this->info('Proses selesai!');
    }
}
