@extends('layout.app')
@include('layout.navbar')

@section('content')
<div class="container mx-auto p-4">
    <h1 class="text-2xl font-bold mb-4">Data Pendaftar</h1>

    <!-- Tombol Export Excel -->
<div class="mb-3">
    <a href="{{ route('pendaftar.export') }}" class="btn btn-success" style="background:#e94f1c; border:none;">
        <i class="fa-solid fa-file-excel"></i> Export Ke Excel
    </a>
</div>

    @if(session('success'))
        <div class="bg-green-200 text-green-800 p-2 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <table id="tabelPendaftar" class="table table-bordered table-striped">
        <thead class="bg-light">
            <tr>
                <th>#</th>
                <th>Nomor Daftar</th>
                <th>Nama</th>
                <th>Asal Sekolah</th>
                <th>Jurusan</th>
                <th>Kampus</th>
                <th>Kelas</th>
                <th>Tanggal Daftar</th>
                

                <!-- Tambahan baru -->
                <th>Nilai TPA</th>
                <th>Token</th>
                <th> Biaya TPA</th>
                <th> Biaya DU</th>
                <th> Daftar Ulang</th>

                <th class="text-center">Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($pendaftar as $index => $p)
                <tr>
                    <td>{{ $index + 1 }}</td>
                   <td>
                        {{ $p->nomor_daftar ?? '-' }}
                    </td>
                    <td>{{ $p->nama_lengkap }}</td>
                    <td>{{ $p->sekolah_asal }}</td>
                    <td>{{ $p->nama_prodi }}</td>
                    <td>{{ $p->nama_kampus }}</td>
                    <td>{{ $p->nama_kelas }}</td>
                    <td>{{ \Carbon\Carbon::parse($p->created_at)->format('d/m/Y H:i') }}</td>

                    <!-- Kolom nilai TPA -->
                    <td>-</td>
                    <td>{{ $p->token }}</td>


                    <td class="text-center">
                @if ($p->bukti_bayar_tpa)
                    <a href="{{ route('biayatpa.show', $p->id_pendaftar) }}" 
                    class="btn btn-success btn-sm">
                            Cek
                        </a>
                @else
                    <a href="{{ route('biayatpa.show', $p->id_pendaftar) }}" 
                     class="btn btn-primary btn-sm">
                            Upload
                        </a>
                @endif
</td>



                   <!-- Aksi Bayar DU -->
                    <td class="text-center">
                         @if ($p->bukti_bayar_du)
                        <a href="{{ route('biayadu.show', $p->id_pendaftar) }}" class="btn btn-success btn-sm">
                            Cek
                        </a>
                    @else
                        <a href="{{ route('biayadu.show', $p->id_pendaftar) }}" class="btn btn-primary btn-sm">
                            Upload
                        </a>
                    @endif



                    <!-- Aksi daftar ulang -->
                    <td class="text-center">
                       @if ($p->status_daftar_ulang == 'belum')<a href="{{ route('admin.daftarUlang.show', $p->id_pendaftar) }}" 
                                class="btn bg-danger btn-sm">
                                Belum
                            </a>
                            
                        @else
                            <span class="badge btn bg-success btn-sm">Sudah</span>
                        @endif 
                    </td>

                    <!-- Tombol Hapus -->
                    <td style="text-align:center;">
                        <form action="{{ route('pendaftar.destroy', $p->id_pendaftar) }}"
                            method="POST"
                            onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                            @csrf
                            @method('DELETE')

                            <button type="submit" 
                                    class="btn btn-warning text-white"
                                    title="Hapus Data ini...">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="13" class="text-center">Belum ada data pendaftar.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    
</div>
@endsection

@push('scripts')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<script>
$(document).ready(function () {
    $('#tabelPendaftar').DataTable({
        pageLength: 10,
        lengthMenu: [5, 10, 25, 50],
        ordering: true,
        searching: true,
        language: {
            search: "Cari:",
            lengthMenu: "Tampilkan _MENU_ data",
            info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
            zeroRecords: "Data tidak ditemukan",
            paginate: {
                previous: "Sebelumnya",
                next: "Berikutnya"
            }
        }
    });
});
</script>
@endpush

