@extends('layout.app')
@include('layout.navbar')

@section('content')
<div class="container mt-4">
    <h3>Biaya Daftar Ulang (DU)</h3>
    <hr>

    <div class="card p-3">
        <h5>Data Pendaftar</h5>
        <table class="table table-bordered">
            <tr>
                <th>Nama</th>
                <td>{{ $data->nama_lengkap }}</td>
            </tr>
            <tr>
                <th>Email</th>
                <td>{{ $data->email }}</td>
            </tr>
            <tr>
                <th>Telepon</th>
                <td>{{ $data->telepon }}</td>
            </tr>
        </table>

        <form action="{{ route('biayadu.update', $data->id_pendaftar) }}" 
              method="POST" enctype="multipart/form-data">
            @csrf

            <label>Biaya Daftar Ulang (Rp)</label>
            <input type="number" name="biaya_du" class="form-control" 
                   value="{{ $data->biaya_du ?? '' }}" placeholder="Masukkan biaya">

            <label class="mt-3">Upload Bukti Pembayaran DU</label>
            <input type="file" name="bukti_bayar_du" class="form-control">

            <!-- Preview bukti lama -->
            @if (!empty($data->bukti_bayar_du))
                <div class="mt-3">
                    <strong>Bukti Pembayaran Lama:</strong><br><br>

                    @php
                        $ext = strtolower(pathinfo($data->bukti_bayar_du, PATHINFO_EXTENSION));
                    @endphp

                    @if(in_array($ext, ['jpg','jpeg','png']))
                        <!-- Preview gambar -->
                        <img src="{{ asset($data->bukti_bayar_du) }}" 
                             class="img-fluid rounded mb-3" style="max-height: 350px;">
                    @elseif($ext === 'pdf')
                        <!-- Preview PDF -->
                        <embed src="{{ asset($data->bukti_bayar_du) }}" 
                               type="application/pdf" width="100%" height="400px" 
                               style="border: 1px solid #ddd;" />
                    @else
                        <p>Tidak bisa menampilkan preview.</p>
                    @endif

                    <a href="{{ asset($data->bukti_bayar_du) }}" 
                       target="_blank" class="btn btn-primary btn-sm">
                        Lihat / Download Bukti
                    </a>
                </div>
            @endif

            <button class="btn btn-success mt-3">Simpan</button>
        </form>
    </div>
</div>
@endsection
