<!-- resources/views/karir/prakerin/index.blade.php -->
@extends('layouts.app')

@section('content')
<div class="container-fluid px-4">
    <div class="card shadow-sm mb-4 border-0 page-header-card">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="h4 fw-bold text-dark-emphasis mb-1">
                        <i class="fas fa-user-tie me-2"></i> Data Prakerin
                    </h2>
                    <ol class="breadcrumb mb-0 ps-0 bg-transparent">
                        <li class="breadcrumb-item"><small class="text-muted"> Daftar data prakerin yang terdaftar di sistem</small></li>
                    </ol>
                </div>
                {{-- Mengarahkan ke rute 'karir.prakerin.create' untuk menambah data --}}
                <a href="{{ route('prakerin.create') }}" class="btn btn-primary custom-btn-add shadow-sm">
                    <i class="fas fa-plus-circle me-2"></i> Tambah Data Prakerin
                </a>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-table me-1"></i>
                Tabel Data Prakerin
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover table-horizontal-lines">
                        <thead>
                            <tr>
                                <th>Posisi</th>
                                <th>Lokasi</th>
                                <th>Jurusan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            {{-- Mengulang data dari variabel $dataPrakerin yang dikirim dari controller --}}
                            @forelse ($dataPrakerin as $prakerin)
                            <tr>
                                <td>{{ $prakerin->posisi }}</td>
                                <td>{{ $prakerin->lokasi }}</td>
                                <td>{{ $prakerin->jurusan }}</td>
                                <td class="text-center">
                                    {{-- Tombol Edit dengan margin kanan --}}
                                    <a href="{{ route('prakerin.edit', $prakerin->id) }}" class="btn btn-sm btn-warning me-2" data-bs-toggle="tooltip" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    {{-- Formulir Hapus --}}
                                    <form action="{{ route('prakerin.destroy', $prakerin->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger" data-bs-toggle="tooltip" title="Hapus" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center">Tidak ada data prakerin yang tersedia.</td>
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
