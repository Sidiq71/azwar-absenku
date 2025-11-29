<?php

namespace App\Http\Controllers;

use App\Models\Bidang;
use App\Models\Karyawan;
use App\Models\Absensi;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalKaryawan = Karyawan::where('role', 'user')->count();
        
        // Karyawan yang absen hadir/terlambat hari ini
        $karyawanHadir = Absensi::where('jenis_absen', 'Hadir')
            ->whereDate('waktu_absen', today())
            ->with('karyawan.bidang')
            ->orderBy('status', 'asc')
            ->orderBy('waktu_absen', 'desc')
            ->get();
        
        // Karyawan yang sakit hari ini
        $karyawanSakit = Absensi::where('status', 'Sakit')
            ->whereDate('created_at', today())
            ->with('karyawan.bidang')
            ->get();
        
        // Karyawan yang izin hari ini
        $karyawanIzin = Absensi::where('status', 'Izin')
            ->whereDate('created_at', today())
            ->with('karyawan.bidang')
            ->get();

        $absenHariIni = $karyawanHadir->count();

        return view('admin.dashboard', [
            'totalKaryawan' => $totalKaryawan,
            'absenHariIni' => $absenHariIni,
            'karyawanHadir' => $karyawanHadir,
            'karyawanSakit' => $karyawanSakit,
            'karyawanIzin' => $karyawanIzin,
        ]);
    }

    public function sakit()
    {
        $karyawanSakit = Absensi::where('status', 'Sakit')
            ->whereDate('created_at', today())
            ->with('karyawan.bidang')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.sakit', [
            'karyawanSakit' => $karyawanSakit
        ]);
    }

    public function izin()
    {
        $karyawanIzin = Absensi::where('status', 'Izin')
            ->whereDate('created_at', today())
            ->with('karyawan.bidang')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.izin', [
            'karyawanIzin' => $karyawanIzin
        ]);
    }
}