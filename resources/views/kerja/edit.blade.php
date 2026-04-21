<!-- resources/views/karir/edit_kerja.blade.php -->
@extends('layouts.app')

@section('content')
<div class="container-fluid px-4">
    <div class="card shadow-sm mb-4 border-0 page-header-card">
        <div class="card-body">
            <div>
                <h2 class="h4 fw-bold text-dark-emphasis mb-1">
                    <i class="fas fa-pencil-alt me-2 text-warning"></i>
                    Edit Data Pekerjaan
                </h2>
                <ol class="breadcrumb mb-0 ps-0 bg-transparent">
                    <li class="breadcrumb-item">
                        <small class="text-muted">Ubah data pekerjaan melalui formulir di bawah ini</small>
                    </li>
                </ol>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-header">
            <i class="fas fa-file-alt me-2"></i>
            Formulir Data Pekerjaan
        </div>

    <form action="{{ route('kerja.update', $kerja->id) }}" method="POST">
        @csrf
        @method('PUT')
    <div class="card-body">    
        <div class="mb-3">
            <label for="posisi" class="form-label">Posisi</label>
            <input type="text" name="posisi" id="posisi" class="form-control" value="{{ old('posisi', $kerja->posisi) }}" required>
            @error('posisi') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="kualifikasi" class="form-label">Kualifikasi (Pisahkan dengan koma)</label>
            <textarea name="kualifikasi" id="kualifikasi" class="form-control">{{ old('kualifikasi', implode(', ', json_decode($kerja->kualifikasi))) }}</textarea>
            @error('kualifikasi') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="job_desk" class="form-label">Job Desk (Pisahkan dengan koma)</label>
            <textarea name="job_desk" id="job_desk" class="form-control">{{ old('job_desk', implode(', ', json_decode($kerja->job_desk))) }}</textarea>
            @error('job_desk') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="lokasi" class="form-label">Lokasi</label>
            <input type="text" name="lokasi" id="lokasi" class="form-control" value="{{ old('lokasi', $kerja->lokasi) }}" required>
            @error('lokasi') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="jurusan" class="form-label">Jurusan</label>
            <input type="text" name="jurusan" id="jurusan" class="form-control" value="{{ old('jurusan', $kerja->jurusan) }}" required>
            @error('jurusan') <div class="text-danger">{{ $message }}</div> @enderror
        </div>
    </div>
    <div class="card-footer text-end">
        <a href="{{ route('kerja.index') }}" class="btn btn-secondary">Batal</a>
        <button type="submit" class="btn btn-primary">Update</button>
    </div>
    </form>
</div>
@endsection
