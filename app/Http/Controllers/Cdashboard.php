<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class Cdashboard extends Controller
{
    public function index()
    {
        // Cek apakah tabel 'pengunjung' ada
        $pengunjungExists = DB::getSchemaBuilder()->hasTable('pengunjung');

        return view('admin.statistik', [
            // Statistik pendaftar
            'pendaftar_hari_ini' => DB::table('pendaftar')
                ->whereDate('created_at', today())->count(),

            'total_pendaftar' => DB::table('pendaftar')->count(),

            'total_daftar_ulang' => DB::table('pendaftar')
                ->whereNotNull('tanggal_daftar_ulang')->count(),

            // Statistik pengunjung (cek dulu tabel ada)
            'pengunjung_hari_ini' => $pengunjungExists
                ? DB::table('pengunjung')->whereDate('waktu', today())->count()
                : 0,

            'total_pengunjung' => $pengunjungExists
                ? DB::table('pengunjung')->count()
                : 0,

            // Statistik per program studi
            'prodi' => DB::table('program_studi')
                ->leftJoin('pendaftar', 'pendaftar.id_prodi', '=', 'program_studi.id_prodi')
                ->select(
                    'program_studi.id_prodi',
                    'program_studi.nama_prodi',
                    DB::raw('COUNT(pendaftar.id_pendaftar) AS jumlah')
                )
                ->groupBy('program_studi.id_prodi', 'program_studi.nama_prodi')
                ->get()
        ]);
    }
}
