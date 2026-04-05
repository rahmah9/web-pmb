@extends('layout.app')
@include('layout.navbar')

@section('content')
<h3>Form Daftar Ulang</h3>

<form action="{{ route('admin.daftarUlang.update', $data->id_pendaftar) }}" method="POST">
    @csrf

    <label>Tanggal Daftar Ulang</label>
    <input type="date" name="tanggal_daftar_ulang" value="{{ $data->tanggal_daftar_ulang }}" class="form-control">

    <label>Status</label>
    <select name="status_daftar_ulang" class="form-control">
        <option value="Belum" {{ $data->status_daftar_ulang == 'belum' ? 'selected' : '' }}>Belum</option>
        <option value="Sudah" {{ $data->status_daftar_ulang == 'sudah' ? 'selected' : '' }}>Sudah</option>
    </select>

    <br>
    <button class="btn btn-success">Simpan</button>
</form>
@endsection
