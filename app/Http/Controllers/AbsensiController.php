<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AbsensiController extends Controller
{
    public function store(Request $request)
    {
        $karyawan = auth('karyawan')->user();
        $now = now();
        $jam = $now->format('H:i');
        
        // Validasi: Cek apakah sudah absen hadir hari ini
        $sudahAbsenHadir = Absensi::where('karyawan_id', $karyawan->id)
            ->whereDate('waktu_absen', today())
            ->where('jenis_absen', 'Hadir')
            ->exists();

        if ($sudahAbsenHadir) {
            return back()->with('error', 'Anda sudah absen hadir hari ini');
        }

        // Validasi: Cek apakah sudah mengirim sakit/izin hari ini
        $sudahKeterangan = Absensi::where('karyawan_id', $karyawan->id)
            ->whereDate('created_at', today())
            ->whereIn('status', ['Sakit', 'Izin'])
            ->exists();

        if ($sudahKeterangan) {
            return back()->with('error', 'Anda sudah mengirim keterangan sakit/izin, tidak bisa absen hadir');
        }

        // Tentukan status berdasarkan jam
        $status = $jam < '08:00' ? 'Hadir' : 'Terlambat';

        // Buat record absensi hadir
        Absensi::create([
            'karyawan_id' => $karyawan->id,
            'waktu_absen' => $now,
            'jenis_absen' => 'Hadir',
            'status' => $status,
        ]);

        return back()->with('success', 'Absen hadir berhasil dicatat dengan status: ' . $status);
    }

    public function storeAbsenPulang(Request $request)
    {
        $karyawan = auth('karyawan')->user();
        $now = now();
        $jam = $now->format('H:i');
        
        // Validasi: Cek apakah sudah mengirim sakit/izin hari ini
        $sudahKeterangan = Absensi::where('karyawan_id', $karyawan->id)
            ->whereDate('created_at', today())
            ->whereIn('status', ['Sakit', 'Izin'])
            ->exists();

        if ($sudahKeterangan) {
            return back()->with('error', 'Anda sudah mengirim keterangan sakit/izin, tidak bisa absen pulang');
        }

        // Validasi: Hanya bisa absen pulang setelah jam 16:50 WIB
        if ($jam < '16:50') {
            return back()->with('error', 'Absen pulang hanya bisa dilakukan setelah jam 16:50 WIB. Waktu sekarang: ' . $jam . ' WIB');
        }

        // Validasi: Cek apakah sudah absen pulang hari ini
        $sudahAbsenPulang = Absensi::where('karyawan_id', $karyawan->id)
            ->whereDate('waktu_absen', today())
            ->where('jenis_absen', 'Pulang')
            ->exists();

        if ($sudahAbsenPulang) {
            return back()->with('error', 'Anda sudah absen pulang hari ini');
        }

        // Validasi: Harus absen hadir dulu
        $sudahAbsenHadir = Absensi::where('karyawan_id', $karyawan->id)
            ->whereDate('waktu_absen', today())
            ->where('jenis_absen', 'Hadir')
            ->exists();

        if (!$sudahAbsenHadir) {
            return back()->with('error', 'Anda harus absen hadir terlebih dahulu sebelum absen pulang');
        }

        // Buat record absensi pulang
        Absensi::create([
            'karyawan_id' => $karyawan->id,
            'waktu_absen' => $now,
            'jenis_absen' => 'Pulang',
            'status' => null,
        ]);

        return back()->with('success', 'Absen pulang berhasil dicatat pada pukul ' . $jam . ' WIB');
    }

    public function getAbsenHariIni()
    {
        $karyawan = auth('karyawan')->user();
        
        $absenHadir = Absensi::where('karyawan_id', $karyawan->id)
            ->whereDate('waktu_absen', today())
            ->where('jenis_absen', 'Hadir')
            ->first();

        $absenPulang = Absensi::where('karyawan_id', $karyawan->id)
            ->whereDate('waktu_absen', today())
            ->where('jenis_absen', 'Pulang')
            ->first();

        // Cek apakah sudah mengirim sakit atau izin
        $sakit = Absensi::where('karyawan_id', $karyawan->id)
            ->whereDate('created_at', today())
            ->where('status', 'Sakit')
            ->first();

        $izin = Absensi::where('karyawan_id', $karyawan->id)
            ->whereDate('created_at', today())
            ->where('status', 'Izin')
            ->first();

        $jamSekarang = now()->format('H:i');
        $bisaAbsenPulang = $jamSekarang >= '16:50';

        return response()->json([
            'absen_hadir' => $absenHadir,
            'absen_pulang' => $absenPulang,
            'sakit' => $sakit,
            'izin' => $izin,
            'jam_sekarang' => $jamSekarang,
            'bisa_absen_pulang' => $bisaAbsenPulang,
        ]);
    }

    public function storeKeterangan(Request $request)
    {
        $request->validate([
            'jenis' => 'required|in:Sakit,Izin',
            'keterangan' => 'required|min:5|max:500',
        ]);

        $karyawan = auth('karyawan')->user();
        
        // Validasi: Cek apakah sudah absen hadir hari ini
        $sudahAbsenHadir = Absensi::where('karyawan_id', $karyawan->id)
            ->whereDate('waktu_absen', today())
            ->where('jenis_absen', 'Hadir')
            ->exists();

        if ($sudahAbsenHadir) {
            return back()->with('error', 'Anda sudah absen hadir, tidak bisa mengirim keterangan sakit/izin');
        }

        // Validasi: Cek apakah sudah mengirim sakit/izin hari ini
        $sudahKeterangan = Absensi::where('karyawan_id', $karyawan->id)
            ->whereDate('created_at', today())
            ->whereIn('status', ['Sakit', 'Izin'])
            ->exists();

        if ($sudahKeterangan) {
            return back()->with('error', 'Anda sudah mengirim keterangan sakit/izin hari ini');
        }

        // Buat record absensi dengan sakit/izin
        Absensi::create([
            'karyawan_id' => $karyawan->id,
            'waktu_absen' => null,
            'jenis_absen' => 'Keterangan',
            'status' => $request->jenis,
            'keterangan' => $request->keterangan,
        ]);

        $jenis = $request->jenis === 'Sakit' ? 'Sakit' : 'Izin';
        return back()->with('success', 'Keterangan ' . $jenis . ' berhasil dikirimkan');
    }
}
