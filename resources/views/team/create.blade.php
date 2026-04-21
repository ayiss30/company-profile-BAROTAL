<!-- resources/views/team/create_team.blade.php -->
@extends('layouts.app')

@section('content')
<div class="container-fluid px-4">
    <div class="card shadow-sm mb-4 border-0 page-header-card">
        <div class="card-body">
            <div>
                <h2 class="h4 fw-bold text-dark-emphasis mb-1">
                    <i class="fas fa-plus-circle me-2 text-success"></i>
                    Tambah Anggota Tim Baru
                </h2>
                <ol class="breadcrumb mb-0 ps-0 bg-transparent">
                    <li class="breadcrumb-item">
                        <small class="text-muted">Isi formulir di bawah untuk menambahkan anggota tim</small>
                    </li>
                </ol>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-header">
            <i class="fas fa-file-alt me-2"></i>
            Formulir Data Anggota Tim
        </div>

    <form action="{{ route('team.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
    <div class="card-body">    
        <div class="mb-3">
            <label for="gambar" class="form-label">Gambar Profil</label>
            <input type="file" name="gambar" id="gambar" class="form-control" required>
            @error('gambar') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="nama" class="form-label">Nama</label>
            <input type="text" name="nama" id="nama" class="form-control" value="{{ old('nama') }}" required>
            @error('nama') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="divisi" class="form-label">Divisi</label>
            <input type="text" name="divisi" id="divisi" class="form-control" value="{{ old('divisi') }}" required>
            @error('divisi') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="job_desk" class="form-label">Job Desk</label>
            <textarea name="job_desk" id="job_desk" class="form-control">{{ old('job_desk') }}</textarea>
            @error('job_desk') <div class="text-danger">{{ $message }}</div> @enderror
        </div>
    </div>
    <div class="card-footer text-end">
        <a href="{{ route('team.index') }}" class="btn btn-secondary">Batal</a>
        <button type="submit" class="btn btn-success">Simpan</button>
    </div>
    </form>
</div>
@endsection
