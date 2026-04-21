<!-- resources/views/portofolio/create.blade.php -->
@extends('layouts.app')

@section('content')
<div class="container-fluid px-4">
    <div class="card shadow-sm mb-4 border-0 page-header-card">
        <div class="card-body">
            <div>
                <h2 class="h4 fw-bold text-dark-emphasis mb-1">
                    <i class="fas fa-plus-circle me-2 text-success"></i>
                    Tambah Data Portofolio Baru
                </h2>
                <ol class="breadcrumb mb-0 ps-0 bg-transparent">
                    <li class="breadcrumb-item">
                        <small class="text-muted">Isi formulir di bawah untuk menambahkan data portofolio</small>
                    </li>
                </ol>
            </div>
        </div>
    </div>
    
    <div class="card">
        <div class="card-header">
            <i class="fas fa-file-alt me-2"></i>
            Formulir Data Portofolio
        </div>

        <form action="{{ route('portofolio.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="card-body">
                <div class="mb-3">
                    <label for="gambar" class="form-label">Gambar</label>
                    <input type="file" name="gambar" id="gambar" class="form-control" required>
                    @error('gambar') <div class="text-danger">{{ $message }}</div> @enderror
                </div>
                
                <div class="mb-3">
                    <label for="judul" class="form-label">Judul</label>
                    <input type="text" name="judul" id="judul" class="form-control" value="{{ old('judul') }}" required>
                    @error('judul') <div class="text-danger">{{ $message }}</div> @enderror
                </div>
                
                <div class="mb-3">
                    <label for="deskripsi" class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" id="deskripsi" class="form-control" rows="4" required>{{ old('deskripsi') }}</textarea>
                    @error('deskripsi') <div class="text-danger">{{ $message }}</div> @enderror
                </div>
            </div>
            
            <div class="card-footer text-end">
                <a href="{{ route('portofolio.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-success">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection