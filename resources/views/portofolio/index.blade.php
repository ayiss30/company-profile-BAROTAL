<!-- resources/views/portofolio/index.blade.php -->
@extends('layouts.app')

@section('content')
<div class="container-fluid px-4">
    <div class="card shadow-sm mb-4 border-0 page-header-card">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="h4 fw-bold text-dark-emphasis mb-1">
                        <i class="fas fa-briefcase me-2"></i> Data Portofolio
                    </h2>
                    <ol class="breadcrumb mb-0 ps-0 bg-transparent">
                        <li class="breadcrumb-item"><small class="text-muted"> Daftar data portofolio yang terdaftar di sistem</small></li>
                    </ol>
                </div>
                <a href="{{ route('portofolio.create') }}" class="btn btn-primary custom-btn-add shadow-sm">
                    <i class="fas fa-plus-circle me-2"></i> Tambah Data Portofolio
                </a>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-table me-1"></i>
                Tabel Data Portofolio
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover table-horizontal-lines">
                        <thead>
                            <tr>
                                <th>Gambar</th>
                                <th>Judul</th>
                                <th>Deskripsi</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            {{-- Mengulang data dari variabel $portofolios yang dikirim dari controller --}}
                            @forelse ($portofolios as $item)
                            <tr>
                                <td><img src="{{ asset('uploads/' . $item->gambar) }}" alt="{{ $item->nama }}" class="img-thumbnail" style="width: 80px;"></td>
                                <td>{{ $item->judul }}</td>
                                <td>{{ Str::limit($item->deskripsi, 100) }}</td>
                                <td class="text-center d-flex justify-content-center">
                                    <a href="{{ route('portofolio.edit', $item->id) }}" class="btn btn-sm btn-warning me-2" data-bs-toggle="tooltip" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('portofolio.destroy', $item->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" data-bs-toggle="tooltip" title="Hapus" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center">Tidak ada data portofolio yang tersedia.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection