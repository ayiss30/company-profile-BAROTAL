<!-- resources/views/team/edit_team.blade.php -->
@extends('layouts.app')

@section('content')
<div class="container-fluid px-4">
    <div class="card shadow-sm mb-4 border-0 page-header-card">
        <div class="card-body">
            <div>
                <h2 class="h4 fw-bold text-dark-emphasis mb-1">
                    <i class="fas fa-pencil-alt me-2 text-warning"></i>
                    Edit Data Anggota Tim
                </h2>
                <ol class="breadcrumb mb-0 ps-0 bg-transparent">
                    <li class="breadcrumb-item">
                        <small class="text-muted">Ubah data anggota tim melalui formulir di bawah ini</small>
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

    <form action="{{ route('team.update', $team->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
    <div class="card-body">    
        <div class="mb-3">
            <label for="gambar" class="form-label">Gambar Profil</label>
            <input type="file" name="gambar" id="gambar" class="form-control">
            <small class="text-muted">Kosongkan jika tidak ingin mengubah gambar.</small>
            @error('gambar') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="nama" class="form-label">Nama</label>
            <input type="text" name="nama" id="nama" class="form-control" value="{{ old('nama', $team->nama) }}" required>
            @error('nama') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="divisi" class="form-label">Divisi</label>
            <input type="text" name="divisi" id="divisi" class="form-control" value="{{ old('divisi', $team->divisi) }}" required>
            @error('divisi') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="job_desk" class="form-label">Jobdesk</label>
            <input type="text" name="job_desk" id="job_desk" class="form-control" value="{{ old('job_desk', $team->job_desk) }}" required>
            @error('job_desk ') <div class="text-danger">{{ $message }}</div> @enderror
        </div>
    </div>
    <div class="card-footer text-end">
        <a href="{{ route('team.index') }}" class="btn btn-secondary">Batal</a>
        <button type="submit" class="btn btn-primary">Update</button>
    </div>
    </form>
</div>
@endsection
