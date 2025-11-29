@extends('layouts.app')

@section('title', 'Edit Bidang')
@section('page-title', 'Edit Bidang')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Form Edit Bidang</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('bidang.update', $bidang->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="nama_bidang" class="form-label">Nama Bidang <span style="color: red;">*</span></label>
                        <input type="text" class="form-control @error('nama_bidang') is-invalid @enderror" 
                               id="nama_bidang" name="nama_bidang" value="{{ old('nama_bidang', $bidang->nama_bidang) }}" 
                               placeholder="Contoh: IT, Keuangan, HR" required>
                        @error('nama_bidang')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Perbarui
                        </button>
                        <a href="{{ route('bidang.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
