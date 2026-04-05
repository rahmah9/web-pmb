<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Pendaftaran</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Select2 -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet"/>

    <style>
        body { background:#f4f4f4; }
        .section-title {
            background:#fff;
            padding:12px 18px;
            border-left:4px solid #c70039;
            margin-top:25px;
            font-weight:600;
            font-size:17px;
        }
        .card { border-radius:10px; }
        label { font-weight:500; margin-top:10px; }
    </style>
</head>
<body>

<div class="container py-4">
<div class="card p-4 shadow">

<h3 class="text-center fw-bold">Form Pendaftaran Mahasiswa Baru</h3>
<p class="text-center text-muted">STMIK Banjarbaru</p>

{{-- ERROR --}}
@if ($errors->any())
<div class="alert alert-danger">
    <ul class="mb-0">
        @foreach ($errors->all() as $e)
            <li>{{ $e }}</li>
        @endforeach
    </ul>
</div>
@endif

@if (session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<form method="POST" action="{{ route('pendaftaran.store') }}" enctype="multipart/form-data">
@csrf

<!-- PROGRAM -->
<div class="section-title">Pilihan Program</div>

<div class="row">
    <div class="col-md-6">
        <label>Kampus</label>
        <select name="kampus" class="form-select select2" required>
            <option value="">Pilih Kampus</option>
            @foreach($kampus as $k)
                <option value="{{ $k->id_kampus }}">{{ $k->nama_kampus }}</option>
            @endforeach
        </select>
    </div>

    <div class="col-md-6">
        <label>Kelas</label>
        <select name="kelas" class="form-select select2" required>
            <option value="">Pilih Kelas</option>
            @foreach($kelasList as $k)
                <option value="{{ $k->id_kelas }}">{{ $k->nama_kelas }}</option>
            @endforeach
        </select>
    </div>
</div>

<label class="mt-3">Program Studi</label>
<select name="prodi" class="form-select select2" required>
    <option value="">Pilih Prodi</option>
    @foreach($prodi as $p)
        <option value="{{ $p->id_prodi }}">{{ $p->nama_prodi }}</option>
    @endforeach
</select>

<!-- BIODATA -->
<div class="section-title">Biodata Pendaftar</div>

<div class="row">
    <div class="col-md-6">
        <label>Nama Lengkap</label>
        <input type="text" name="nama" class="form-control" required>
    </div>
    <div class="col-md-6">
        <label>NIK</label>
        <input type="text" name="nik" class="form-control" required>
    </div>
</div>

<div class="row">
    <div class="col-md-4">
        <label>Jenis Kelamin</label>
        <select name="jk" class="form-select" required>
            <option value="">-- Pilih --</option>
            <option value="L">Laki-laki</option>
            <option value="P">Perempuan</option>
        </select>
    </div>
    <div class="col-md-4">
        <label>Tempat Lahir</label>
        <input type="text" name="tempat_lahir" class="form-control">
    </div>
    <div class="col-md-4">
        <label>Tanggal Lahir</label>
        <input type="date" name="tgl_lahir" class="form-control">
    </div>
</div>

<label class="mt-3">Alamat</label>
<textarea name="alamat" class="form-control"></textarea>

<!-- WILAYAH -->
<div class="row mt-3">
    <div class="col-md-4">
        <label>Provinsi</label>
        <select id="provinsi" name="provinsi" class="form-select select2" required>
            <option value="">Pilih Provinsi</option>
            @foreach($provinsi as $p)
                <option value="{{ $p->id }}">{{ $p->nama }}</option>
            @endforeach
        </select>
    </div>

    <div class="col-md-4">
        <label>Kabupaten</label>
        <select id="kabupaten" name="kabupaten" class="form-select select2" required></select>
    </div>

    <div class="col-md-4">
        <label>Kecamatan</label>
        <select id="kecamatan" name="kecamatan" class="form-select select2" required></select>
    </div>
</div>

<div class="row mt-3">
    <div class="col-md-6">
        <label>Kelurahan</label>
        <select id="kelurahan" name="kelurahan" class="form-select select2" required></select>
    </div>
    <div class="col-md-6">
        <label>Kode Pos</label>
        <input type="text" name="kode_pos" class="form-control" required>
    </div>
</div>

<!-- KONTAK -->
<div class="row mt-2">
    <div class="col-md-6">
        <label>WhatsApp</label>
        <input type="text" name="wa" class="form-control" required>
    </div>
    <div class="col-md-6">
        <label>Email</label>
        <input type="email" name="email" class="form-control" required>
    </div>
</div>

<div class="row mt-2">
    <div class="col-md-6">
        <label>Asal Sekolah</label>
        <input type="text"
               name="asal_sekolah"
               class="form-control"
               required
               placeholder="Contoh: SMA Negeri 1 Banjarbaru">
    </div>

    <div class="col-md-6">
        <label>Tahun Lulus</label>
        <input type="text"
               name="tahun_lulus"
               class="form-control"
               required
               placeholder="Contoh: 2024">
    </div>
</div>


<!-- ORANG TUA -->
<div class="section-title">Data Orang Tua</div>
<input type="text" name="ayah" class="form-control" placeholder="Nama Ayah">
<input type="text" name="ibu" class="form-control mt-2" placeholder="Nama Ibu">

<!-- BERKAS -->
<div class="section-title">Upload Berkas</div>
<input type="file" name="ijazah" class="form-control">
<input type="file" name="kk" class="form-control mt-2">
<input type="file" name="pasfoto" class="form-control mt-2">
<input type="file" name="bukti_bayar" class="form-control mt-2" required>

<!-- CAPTCHA -->
@php $a = rand(10,50); $b = rand(1,10); @endphp
<div class="section-title">Konfirmasi</div>
<label class="fw-bold text-danger">{{ $a }} + {{ $b }} = ?</label>
<input type="hidden" name="captcha_a" value="{{ $a }}">
<input type="hidden" name="captcha_b" value="{{ $b }}">
<input type="text" name="captcha_answer" class="form-control w-25" required>

<div class="form-check mt-3">
    <input type="checkbox" name="setuju" class="form-check-input" required>
    <label class="form-check-label">Saya menyatakan data benar</label>
</div>

<div class="text-end mt-4">
    <button class="btn btn-primary">Kirim Form</button>
</div>

</form>
</div>
</div>

<!-- JS -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
$('.select2').select2({ width:'100%' });

// AJAX wilayah
$('#provinsi').change(function(){
    fetch('/get-kabupaten/'+this.value)
    .then(res=>res.json())
    .then(d=>{
        $('#kabupaten').empty().append('<option></option>');
        d.forEach(i=>$('#kabupaten').append(`<option value="${i.id}">${i.nama}</option>`));
    });
});

$('#kabupaten').change(function(){
    fetch('/get-kecamatan/'+this.value)
    .then(res=>res.json())
    .then(d=>{
        $('#kecamatan').empty().append('<option></option>');
        d.forEach(i=>$('#kecamatan').append(`<option value="${i.id}">${i.nama}</option>`));
    });
});

$('#kecamatan').change(function(){
    fetch('/get-kelurahan/'+this.value)
    .then(res=>res.json())
    .then(d=>{
        $('#kelurahan').empty().append('<option></option>');
        d.forEach(i=>$('#kelurahan').append(`<option value="${i.id}">${i.nama}</option>`));
    });
});
</script>

</body>
</html>
