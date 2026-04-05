@extends('layout.app')

@section('content')
@include('layout.navbar')

<div class="container mt-4">

    <h3 class="mb-4 fw-bold">Statistik</h3>

    <div class="row">

        <div class="col-md-3 mb-3">
            <div class="card text-white bg-danger shadow">
                <div class="card-body">
                    <h5>PENDAFTAR HARI INI</h5>
                    <h2>{{ $pendaftar_hari_ini ?? 0 }}</h2>
                    <small>Data Pendaftar</small>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card text-white bg-success shadow">
                <div class="card-body">
                    <h5>BUKTI PENDAFTARAN</h5>
                    <h2>{{ $total_pendaftar ?? 0 }}</h2>
                    <small>Total Bukti</small>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card text-white bg-primary shadow">
                <div class="card-body">
                    <h5>BUKTI DAFTAR ULANG</h5>
                    <h2>{{ $total_daftar_ulang ?? 0 }}</h2>
                    <small>Total Daftar Ulang</small>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card text-white bg-purple shadow" style="background:#6f42c1 !important;">
                <div class="card-body">
                    <h5>PENGUNJUNG HARI INI</h5>
                    <h2>{{ $pengunjung_hari_ini ?? 0 }}</h2>
                    <small>Data Pengunjung</small>
                </div>
            </div>
        </div>

    </div>

    <div class="row mt-3">

        <div class="col-md-3 mb-3">
            <div class="card text-white" style="background:#d81b60">
                <div class="card-body">
                    <h5>Yang Sedang Online</h5>
                    <h6>Home: 0 • Form: 0</h6>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card text-white bg-warning shadow">
                <div class="card-body">
                    <h5>Total Pengunjung</h5>
                    <h2>{{ $total_pengunjung ?? 0 }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card text-white bg-orange shadow" style="background:#ff9800 !important;">
                <div class="card-body">
                    <h5>Total Pendaftar</h5>
                    <h2>{{ $total_pendaftar ?? 0 }}</h2>
                </div>
            </div>
        </div>

        @foreach ($prodi ?? [] as $p)
        <div class="col-md-3 mb-3">
            <div class="card text-white bg-info shadow">
                <div class="card-body">
                    <h5>{{ strtoupper($p->nama_prodi) }}</h5>
                    <h2>{{ $p->jumlah ?? 0 }}</h2>
                    <small>Program Studi</small>
                </div>
            </div>
        </div>
        @endforeach

    </div>

</div>

@endsection
