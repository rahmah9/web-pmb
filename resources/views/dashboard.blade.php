@extends('layout.app')
@section('content')
@include('layout.navbar')

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PMB STMIK Banjarbaru</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body>

<!-- Banner / Slider Sederhana -->
<div class="container mt-4">
    <div class="p-4 rounded" style="background:#f7f7f7; border:1px solid #e0e0e0; text-align:center;">
        <h2 class="mb-2" style="color:#ff8800; font-weight:700;">SELAMAT DATANG DI PMB STMIK BANJARBARU</h2>
        <p style="font-size:16px;">Penerimaan Mahasiswa Baru Tahun Akademik 2025/2026</p>
    </div>
</div>

<!-- Menu Cepat -->
<div class="container mt-4">
    <div class="row text-center">
        <div class="col-md-3 mb-3">
            <a href="#" class="btn btn-outline-primary w-100 py-3">Waktu Pendaftaran</a>
        </div>
        <div class="col-md-3 mb-3">
            <a href="#" class="btn btn-outline-primary w-100 py-3">Brosur</a>
        </div>
        <div class="col-md-3 mb-3">
            <a href="#" class="btn btn-outline-primary w-100 py-3">Persyaratan</a>
        </div>
        <div class="col-md-3 mb-3">
            <a href="#" class="btn btn-outline-primary w-100 py-3">Biaya Kuliah</a>
        </div>
    </div>
</div>

<!-- Info dan Kelas -->
<div class="container mt-5">
    <h3 class="text-center" style="color:#ff8800; font-weight:700;">PILIHAN KELAS PERKULIAHAN STMIK BANJARBARU</h3>
    <hr>

    <div class="row mt-4">
        <!-- Kelas Reguler -->
        <div class="col-md-6">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header text-white text-center" style="background:#1e9c47;">
                    <h5 style="margin:0; font-weight:700;">PERKULIAHAN<br>KELAS REGULER</h5>
                </div>
                <div class="card-body" style="font-size:14px;">
                    <p>Perkuliahan Kelas Reguler adalah kelas perkuliahan STMIK Banjarbaru seperti pada umumnya.</p>
                    <p>Mahasiswa mengikuti perkuliahan dengan datang ke kampus sesuai jadwal perkuliahan yang dibuat oleh Program Studi pada tiap awal semester.</p>
                    <p>Perkuliahan dilaksanakan dengan tatap muka di kelas dan dikombinasikan dengan penggunaan E-Learning STMIK Banjarbaru.</p>
                    <hr>
                    <a href="{{ route('form.pendaftaran') }}" class="btn btn-outline-success w-100 py-2">
    SAYA MENDAFTAR KELAS INI
</a>

                </div>
            </div>
        </div>

        <!-- Kelas Sore -->
        <div class="col-md-6">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header text-white text-center" style="background:#e06a34;">
                    <h5 style="margin:0; font-weight:700;">PERKULIAHAN<br>KELAS SORE</h5>
                </div>
                <div class="card-body" style="font-size:14px;">
                    <p>Perkuliahan Kelas Reguler Sore adalah kelas perkuliahan yang dilaksanakan mulai dari jam 16.00 s/d selesai.</p>
                    <p>Kelas ini ditujukan untuk Mahasiswa yang sudah bekerja, perkuliahan dimulai saat jam kantor sudah selesai.</p>
                    <p>Informasi lebih lanjut, silahkan hubungi nomor kontak tim marketing STMIK Banjarbaru.</p>
                    <hr>
                    <a href="#" class="btn btn-outline-success w-100 py-2">SAYA MENDAFTAR KELAS INI</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
@endsection