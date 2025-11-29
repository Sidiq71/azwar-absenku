@extends('layouts.app')

@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard Admin')

@section('extra-css')
<style>
    .status-badge-hadir {
        background: #d4edda;
        color: #155724;
        padding: 5px 10px;
        border-radius: 5px;
        font-size: 12px;
        font-weight: 600;
    }

    .status-badge-terlambat {
        background: #fff3cd;
        color: #856404;
        padding: 5px 10px;
        border-radius: 5px;
        font-size: 12px;
        font-weight: 600;
    }

    .section-title {
        font-size: 18px;
        font-weight: 700;
        color: #333;
        margin: 30px 0 20px 0;
        border-bottom: 3px solid #667eea;
        padding-bottom: 10px;
    }

    .empty-state {
        text-align: center;
        padding: 30px;
        color: #999;
        background: #f8f9fa;
        border-radius: 10px;
    }

    .card-link {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 15px;
        background: #f8f9fa;
        border-radius: 8px;
        margin-bottom: 10px;
        text-decoration: none;
        color: inherit;
        transition: all 0.3s;
    }

    .card-link:hover {
        background: #e9ecef;
        transform: translateX(5px);
    }

    .card-link-icon {
        font-size: 32px;
        width: 50px;
        text-align: center;
    }

    .table-item {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px 0;
        border-bottom: 1px solid #eee;
    }

    .table-item:last-child {
        border-bottom: none;
    }

    .table-item-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        object-fit: cover;
        flex-shrink: 0;
    }

    .table-item-avatar-init {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: #667eea;
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        font-size: 14px;
        flex-shrink: 0;
    }
</style>
@endsection

@section('content')
<div class="row">
    <!-- Total Karyawan -->
    <div class="col-md-4 mb-4">
        <div class="card" style="border-left: 5px solid #667eea;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-subtitle mb-2 text-muted">Total Karyawan</h6>
                        <h2 class="card-title" style="color: #667eea;">{{ $totalKaryawan }}</h2>
                    </div>
                    <div style="font-size: 40px; color: #667eea; opacity: 0.3;">
                        <i class="fas fa-users"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Sudah Absen Hari Ini -->
    <div class="col-md-4 mb-4">
        <div class="card" style="border-left: 5px solid #28a745;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-subtitle mb-2 text-muted">Hadir/Terlambat</h6>
                        <h2 class="card-title" style="color: #28a745;">{{ $karyawanHadir->count() }}</h2>
                    </div>
                    <div style="font-size: 40px; color: #28a745; opacity: 0.3;">
                        <i class="fas fa-check-circle"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Sakit/Izin -->
    <div class="col-md-4 mb-4">
        <div class="card" style="border-left: 5px solid #ffc107;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-subtitle mb-2 text-muted">Sakit/Izin</h6>
                        <h2 class="card-title" style="color: #ffc107;">{{ $karyawanSakit->count() + $karyawanIzin->count() }}</h2>
                    </div>
                    <div style="font-size: 40px; color: #ffc107; opacity: 0.3;">
                        <i class="fas fa-exclamation-circle"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Links -->
<div class="card mb-4">
    <div class="card-body">
        <h5 style="margin-bottom: 15px; font-weight: 700;">
            <i class="fas fa-link"></i> Akses Cepat
        </h5>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 15px;">
            <a href="{{ route('admin.sakit') }}" class="card-link">
                <div style="flex: 1;">
                    <div style="font-weight: 700; color: #721c24;">Daftar Sakit</div>
                    <small style="color: #999;">{{ $karyawanSakit->count() }} karyawan</small>
                </div>
                <div class="card-link-icon" style="color: #dc3545;">
                    <i class="fas fa-hospital-user"></i>
                </div>
            </a>
            <a href="{{ route('admin.izin') }}" class="card-link">
                <div style="flex: 1;">
                    <div style="font-weight: 700; color: #084298;">Daftar Izin</div>
                    <small style="color: #999;">{{ $karyawanIzin->count() }} karyawan</small>
                </div>
                <div class="card-link-icon" style="color: #0d6efd;">
                    <i class="fas fa-clipboard"></i>
                </div>
            </a>
        </div>
    </div>
</div>

<!-- Section 1: Daftar Hadir & Terlambat -->
<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0">
            <i class="fas fa-check-circle"></i> Daftar Hadir & Terlambat - Hari Ini
        </h5>
    </div>
    <div class="card-body">
        @if($karyawanHadir->count() > 0)
            <div style="max-height: 400px; overflow-y: auto;">
                @foreach($karyawanHadir as $absensi)
                    <div class="table-item">
                        @if($absensi->karyawan->foto)
                            <img src="{{ asset('storage/' . $absensi->karyawan->foto) }}" 
                                 alt="{{ $absensi->karyawan->nama }}" 
                                 class="table-item-avatar">
                        @else
                            <div class="table-item-avatar-init">
                                {{ substr($absensi->karyawan->nama, 0, 1) }}
                            </div>
                        @endif
                        <div style="flex: 1;">
                            <div style="font-weight: 600;">{{ $absensi->karyawan->nama }}</div>
                            <small style="color: #999;">{{ $absensi->karyawan->bidang->nama_bidang }}</small>
                        </div>
                        <div style="text-align: right;">
                            <div style="font-size: 12px; color: #999;">{{ $absensi->waktu_absen->format('H:i:s') }} WIB</div>
                            @if($absensi->status === 'Hadir')
                                <span class="status-badge-hadir">✓ Hadir</span>
                            @else
                                <span class="status-badge-terlambat">⚠ Terlambat</span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="empty-state">
                <i class="fas fa-inbox" style="font-size: 32px; margin-bottom: 10px;"></i>
                <p>Belum ada karyawan yang absen hari ini</p>
            </div>
        @endif
    </div>
</div>

<!-- Section 2: Daftar Sakit -->
<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0">
            <i class="fas fa-hospital-user"></i> Daftar Karyawan Sakit - Hari Ini
        </h5>
    </div>
    <div class="card-body">
        @if($karyawanSakit->count() > 0)
            <div style="max-height: 400px; overflow-y: auto;">
                @foreach($karyawanSakit as $sakit)
                    <div class="table-item">
                        @if($sakit->karyawan->foto)
                            <img src="{{ asset('storage/' . $sakit->karyawan->foto) }}" 
                                 alt="{{ $sakit->karyawan->nama }}" 
                                 class="table-item-avatar">
                        @else
                            <div class="table-item-avatar-init">
                                {{ substr($sakit->karyawan->nama, 0, 1) }}
                            </div>
                        @endif
                        <div style="flex: 1;">
                            <div style="font-weight: 600;">{{ $sakit->karyawan->nama }}</div>
                            <small style="color: #999;">{{ $sakit->keterangan }}</small>
                        </div>
                        <div style="text-align: right;">
                            <div style="font-size: 12px; color: #999;">{{ $sakit->created_at->format('H:i:s') }} WIB</div>
                            <span style="background: #f8d7da; color: #721c24; padding: 5px 10px; border-radius: 5px; font-size: 12px; font-weight: 600;">🏥 Sakit</span>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="empty-state">
                <i class="fas fa-smile" style="font-size: 32px; margin-bottom: 10px;"></i>
                <p>Tidak ada karyawan yang sakit hari ini</p>
            </div>
        @endif
    </div>
</div>

<!-- Section 3: Daftar Izin -->
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">
            <i class="fas fa-clipboard"></i> Daftar Karyawan Izin - Hari Ini
        </h5>
    </div>
    <div class="card-body">
        @if($karyawanIzin->count() > 0)
            <div style="max-height: 400px; overflow-y: auto;">
                @foreach($karyawanIzin as $izin)
                    <div class="table-item">
                        @if($izin->karyawan->foto)
                            <img src="{{ asset('storage/' . $izin->karyawan->foto) }}" 
                                 alt="{{ $izin->karyawan->nama }}" 
                                 class="table-item-avatar">
                        @else
                            <div class="table-item-avatar-init">
                                {{ substr($izin->karyawan->nama, 0, 1) }}
                            </div>
                        @endif
                        <div style="flex: 1;">
                            <div style="font-weight: 600;">{{ $izin->karyawan->nama }}</div>
                            <small style="color: #999;">{{ $izin->keterangan }}</small>
                        </div>
                        <div style="text-align: right;">
                            <div style="font-size: 12px; color: #999;">{{ $izin->created_at->format('H:i:s') }} WIB</div>
                            <span style="background: #cfe2ff; color: #084298; padding: 5px 10px; border-radius: 5px; font-size: 12px; font-weight: 600;">📋 Izin</span>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="empty-state">
                <i class="fas fa-clipboard-check" style="font-size: 32px; margin-bottom: 10px;"></i>
                <p>Tidak ada karyawan yang izin hari ini</p>
            </div>
        @endif
    </div>
</div>
@endsection
