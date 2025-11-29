<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bidang extends Model
{
    protected $table = 'bidang';
    protected $fillable = ['nama_bidang'];

    public function karyawan()
    {
        return $this->hasMany(Karyawan::class, 'bidang_id');
    }
}
