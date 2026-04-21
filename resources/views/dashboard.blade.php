@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
    </div>

    <!-- Content Row -->
    <div class="row">

        <!-- Lowongan Kerja Card Example -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Lowongan Kerja</div>
                            <!-- Replaced hardcoded number with a dynamic variable -->
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $dataKerja ?? 0 }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-briefcase fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Lowongan Magang Card Example -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Lowongan Magang</div>
                            <!-- Replaced hardcoded number with a dynamic variable -->
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $dataMagang ?? 0 }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-user-tie fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Lowongan Prakerin Card Example -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Lowongan Prakerin</div>
                            <!-- Replaced hardcoded number with a dynamic variable -->
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $dataPrakerin ?? 0 }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-graduation-cap fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Portofolio Card Example -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Total Portofolio</div>
                            <!-- Replaced hardcoded number with a dynamic variable -->
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $portofolios ?? 0 }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-folder-open fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Content Row -->
    <div class="row">
        <!-- Lowongan Kerja Terbaru Table -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Lowongan Kerja Terbaru</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>Posisi</th>
                                    <th>Lokasi</th>
                                    <th>Jurusan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Looping through data from the controller -->
                                @foreach($recentdataKerja as $kerja)
                                <tr>
                                    <td>{{ $kerja->posisi }}</td>
                                    <td>{{ $kerja->lokasi }}</td>
                                    <td>{{ $kerja->jurusan }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Lowongan Magang Terbaru Table -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-success">Lowongan Magang Terbaru</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered" id="dataTable2" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>Posisi</th>
                                    <th>Lokasi</th>
                                    <th>Jurusan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Looping through data from the controller -->
                                @foreach($recentdataMagang as $magang)
                                <tr>
                                    <td>{{ $magang->posisi }}</td>
                                    <td>{{ $magang->lokasi }}</td>
                                    <td>{{ $magang->jurusan }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Portofolio Terbaru Table -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-warning">Portofolio Terbaru</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered" id="dataTable3" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>Judul</th>
                                    <th>Deskripsi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Looping through data from the controller -->
                                @foreach($recentportofolios as $portofolio)
                                <tr>
                                    <td>{{ $portofolio->judul }}</td>
                                    <td>{{ $portofolio->deskripsi }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Lowongan Prakerin Terbaru Table -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-info">Lowongan Prakerin Terbaru</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered" id="dataTable4" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>Posisi</th>
                                    <th>Lokasi</th>
                                    <th>Jurusan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Looping through data from the controller -->
                                @foreach($recentdataPrakerin as $prakerin)
                                <tr>
                                    <td>{{ $prakerin->posisi }}</td>
                                    <td>{{ $prakerin->lokasi }}</td>
                                    <td>{{ $prakerin->jurusan }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
