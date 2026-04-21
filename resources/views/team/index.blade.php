<!-- resources/views/team/index.blade.php -->
@extends('layouts.app')

@section('title', 'Manajemen Tim')

@section('content')
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Manajemen Tim</h1>
            <a href="{{ route('team.create') }}" class="btn btn-primary custom-btn-add shadow-sm">
                <i class="fas fa-plus-circle me-2"></i> Tambah Data Team
        </a>
    </div>

    <!-- Data Table -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Data Tim</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Gambar</th>
                            <th>Nama</th>
                            <th>Divisi</th>
                            <th>Job Desk</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                            @forelse ($dataTeam as $team)
                            <tr>
                                <td><img src="{{ asset('uploads/' . $team->gambar) }}" alt="{{ $team->nama }}" class="img-thumbnail" style="width: 80px;"></td>
                                <td>{{ $team->nama }}</td>
                                <td>{{ $team->divisi }}</td>
                                <td>{{ $team->job_desk }}</td>
                                <td class="text-center">
                                    {{-- Tombol Edit dengan margin kanan --}}
                                    <a href="{{ route('team.edit', $team->id) }}" class="btn btn-sm btn-warning me-2" data-bs-toggle="tooltip" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    {{-- Formulir Hapus --}}
                                    <form action="{{ route('team.destroy', $team->id) }}" method="POST" style="display:inline;">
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
                                <td colspan="7" class="text-center">Tidak ada data team yang tersedia.</td>
                            </tr>
                            @endforelse
                        </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

