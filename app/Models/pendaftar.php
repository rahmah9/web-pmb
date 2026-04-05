<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pendaftar extends Model
{
    protected $table = 'pendaftar';
    protected $primaryKey = 'id_pendaftar';
    public $timestamps = false; // kamu pakai created_at manual

    protected $fillable = [
        'id_kampus',
        'id_prodi',
        'id_kelas',
        'nama_lengkap',
        'nik',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'alamat',
        'provinsi',
        'kabupaten',
        'kecamatan',
        'kelurahan',
        'kode_pos',
        'telepon',
        'email',
        'sekolah_asal',
        'tahun_lulus',
        'ayah',
        'ibu',
        'catatan',
        'nilai_tpa',
        'biaya_tpa',
        'biaya_du',
        'status_daftar_ulang',
        'tanggal_daftar_ulang',
        'created_at'
    ];

    // RELASI
    public function kampus()
    {
        return $this->belongsTo(Kampus::class, 'id_kampus');
    }

    public function prodi()
    {
        return $this->belongsTo(ProgramStudi::class, 'id_prodi');
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'id_kelas');
    }

    public function berkas()
    {
        return $this->hasMany(Berkas::class, 'id_pendaftar');
    }
}
