<!-- resources/views/karir/magang/index.blade.php -->
@extends('layouts.app')

@section('content')
<div class="container-fluid px-4">
    <div class="card shadow-sm mb-4 border-0 page-header-card">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="h4 fw-bold text-dark-emphasis mb-1">
                        <i class="fas fa-user-tie me-2"></i>  Data Magang
                    </h2>
                    <ol class="breadcrumb mb-0 ps-0 bg-transparent">
                        <li class="breadcrumb-item"><small class="text-muted">  Daftar data magang yang terdaftar di sistem</small></li>
                    </ol>
                </div>
                <a href="{{ route('magang.create') }}" class="btn btn-primary custom-btn-add shadow-sm">
                    <i class="fas fa-plus-circle me-2"></i> Tambah Data Magang
                </a>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-table me-1"></i>
                Tabel Data Magang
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
                            {{-- DIASUMSIKAN Controller mengirim variabel $dataMagang --}}
                            @forelse ($dataMagang as $magang)
                            <tr>
                                <td>{{ $magang->posisi }}</td>
                                <td>{{ $magang->lokasi }}</td>
                                <td>{{ $magang->jurusan }}</td>
                               <td class="text-center">
                                    <a href="{{ route('magang.edit', $magang->id) }}" class="btn btn-sm btn-warning me-2" data-bs-toggle="tooltip" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('magang.destroy', $magang->id) }}" method="POST" style="display:inline;">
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
                                <td colspan="6" class="text-center">Tidak ada data magang yang tersedia.</td>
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
