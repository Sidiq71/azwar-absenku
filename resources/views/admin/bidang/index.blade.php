@extends('layouts.app')

@section('title', 'Manajemen Bidang')
@section('page-title', 'Manajemen Bidang')

@section('content')
<div class="page-header">
    <h1><i class="fas fa-building"></i> Manajemen Bidang</h1>
    <a href="{{ route('bidang.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Tambah Bidang
    </a>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Daftar Bidang</h5>
    </div>
    <div class="card-body">
        @if($bidang->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th width="50">No</th>
                            <th>Nama Bidang</th>
                            <th width="200">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($bidang as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    {{ $item->nama_bidang }}
                                    @if($item->karyawan()->count() > 0)
                                        <span class="badge bg-secondary" title="Memiliki {{ $item->karyawan()->count() }} karyawan">
                                            ({{ $item->karyawan()->count() }} staff)
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="{{ route('bidang.edit', $item->id) }}" class="btn btn-sm btn-warning">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        @if($item->karyawan()->count() == 0)
                                            <form action="{{ route('bidang.destroy', $item->id) }}" method="POST" style="display:inline;" 
                                                  onsubmit="return confirm('Yakin ingin menghapus bidang ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">
                                                    <i class="fas fa-trash"></i> Hapus
                                                </button>
                                            </form>
                                        @else
                                            <button type="button" class="btn btn-sm btn-danger" disabled title="Tidak bisa dihapus karena ada {{ $item->karyawan()->count() }} karyawan">
                                                <i class="fas fa-trash"></i> Hapus
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="mt-3">
                {{ $bidang->links('pagination::bootstrap-5') }}
            </div>
        @else
            <div class="alert alert-info" role="alert">
                <i class="fas fa-info-circle"></i> Belum ada data bidang. <a href="{{ route('bidang.create') }}">Tambah sekarang</a>
            </div>
        @endif
    </div>
</div>
@endsection
