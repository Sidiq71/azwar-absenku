@extends('layouts.app')

@section('title', 'Daftar Karyawan Sakit')
@section('page-title', 'Daftar Karyawan Sakit')

@section('extra-css')
<style>
    .content-header {
        margin-bottom: 30px;
    }

    .btn-back {
        display: inline-block;
        padding: 10px 20px;
        background: #667eea;
        color: white;
        border-radius: 8px;
        text-decoration: none;
        margin-bottom: 20px;
        transition: all 0.3s;
    }

    .btn-back:hover {
        background: #764ba2;
        transform: translateY(-2px);
    }

    .card {
        background: white;
        border-radius: 15px;
        padding: 30px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        margin-bottom: 20px;
    }

    .card h3 {
        color: #667eea;
        margin-bottom: 20px;
        font-weight: 700;
    }

    .table {
        width: 100%;
        border-collapse: collapse;
    }

    .table thead th {
        background: #f8f9fa;
        padding: 15px;
        text-align: left;
        font-weight: 700;
        color: #333;
        border-bottom: 2px solid #e0e0e0;
    }

    .table tbody td {
        padding: 15px;
        border-bottom: 1px solid #eee;
    }

    .table tbody tr:hover {
        background: #f8f9fa;
    }

    .badge {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .badge-sakit {
        background: #f8d7da;
        color: #721c24;
    }

    .keterangan-text {
        color: #666;
        font-size: 14px;
        line-height: 1.5;
    }

    .empty-state {
        text-align: center;
        padding: 40px;
        color: #999;
    }

    .empty-state i {
        font-size: 48px;
        color: #ddd;
        margin-bottom: 10px;
    }

    .stats-row {
        display: flex;
        gap: 15px;
        margin-bottom: 30px;
    }

    .stat-card {
        flex: 1;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 20px;
        border-radius: 10px;
        text-align: center;
    }

    .stat-card h4 {
        margin: 0;
        font-size: 28px;
        font-weight: 700;
    }

    .stat-card p {
        margin: 5px 0 0 0;
        opacity: 0.9;
    }
</style>
@endsection

@section('content')
<div class="content-header">
    <a href="{{ route('admin.dashboard') }}" class="btn-back">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="card">
    <h3><i class="fas fa-hospital-user"></i> Daftar Karyawan Sakit - Hari Ini</h3>
    
    <div class="stats-row">
        <div class="stat-card">
            <h4>{{ $karyawanSakit->count() }}</h4>
            <p>Total Karyawan Sakit</p>
        </div>
    </div>

    @if($karyawanSakit->count() > 0)
        <div style="overflow-x: auto;">
            <table class="table">
                <thead>
                    <tr>
                        <th style="width: 5%;">No</th>
                        <th style="width: 20%;">Nama Karyawan</th>
                        <th style="width: 15%;">Bidang</th>
                        <th style="width: 20%;">Jam Pengajuan</th>
                        <th style="width: 40%;">Keterangan/Alasan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($karyawanSakit as $index => $sakit)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                <strong>{{ $sakit->karyawan->nama }}</strong><br>
                                <small style="color: #999;">NIP: {{ $sakit->karyawan->nip }}</small>
                            </td>
                            <td>{{ $sakit->karyawan->bidang->nama_bidang }}</td>
                            <td>
                                {{ $sakit->created_at->format('H:i:s') }} WIB<br>
                                <small style="color: #999;">{{ $sakit->created_at->format('d M Y') }}</small>
                            </td>
                            <td>
                                <div class="keterangan-text">
                                    {{ $sakit->keterangan }}
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="empty-state">
            <i class="fas fa-smile"></i>
            <h4>Tidak Ada Karyawan yang Sakit</h4>
            <p>Semua karyawan dalam kondisi sehat hari ini</p>
        </div>
    @endif
</div>
@endsection
