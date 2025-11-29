@extends('layouts.app')

@section('title', 'Manajemen Karyawan')
@section('page-title', 'Manajemen Karyawan')

@section('content')
<div class="page-header">
    <h1><i class="fas fa-users"></i> Manajemen Karyawan</h1>
    <a href="{{ route('karyawan.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Tambah Karyawan
    </a>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Daftar Karyawan</h5>
    </div>
    <div class="card-body">
        @if($karyawan->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th width="50">No</th>
                            <th width="80">Foto</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>NIP</th>
                            <th>Jabatan</th>
                            <th>Bidang</th>
                            <th width="200">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($karyawan as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    @if($item->foto)
                                        <img src="{{ asset('storage/' . $item->foto) }}" 
                                             alt="{{ $item->nama }}" 
                                             style="width: 50px; height: 50px; border-radius: 50%; object-fit: cover;">
                                    @else
                                        <div style="width: 50px; height: 50px; border-radius: 50%; background: #667eea; color: white; display: flex; align-items: center; justify-content: center; font-weight: bold;">
                                            {{ substr($item->nama, 0, 1) }}
                                        </div>
                                    @endif
                                </td>
                                <td>{{ $item->nama }}</td>
                                <td>{{ $item->email }}</td>
                                <td>{{ $item->nip }}</td>
                                <td>{{ $item->jabatan }}</td>
                                <td><span class="badge bg-info">{{ $item->bidang->nama_bidang }}</span></td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="{{ route('karyawan.edit', $item->id) }}" class="btn btn-sm btn-warning">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <form action="{{ route('karyawan.destroy', $item->id) }}" method="POST" style="display:inline;" 
                                              onsubmit="return confirm('Yakin ingin menghapus karyawan ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                <i class="fas fa-trash"></i> Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="mt-3">
                {{ $karyawan->links('pagination::bootstrap-5') }}
            </div>
        @else
            <div class="alert alert-info" role="alert">
                <i class="fas fa-info-circle"></i> Belum ada data karyawan. <a href="{{ route('karyawan.create') }}">Tambah sekarang</a>
            </div>
        @endif
    </div>
</div>
@endsection
