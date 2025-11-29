<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Absensi extends Model
{
    protected $table = 'absensi';
    protected $fillable = ['karyawan_id', 'waktu_absen', 'jenis_absen', 'status', 'keterangan'];

    protected $casts = [
        'waktu_absen' => 'datetime',
    ];

    public function karyawan()
    {
        return $this->belongsTo(Karyawan::class, 'karyawan_id');
    }
}
