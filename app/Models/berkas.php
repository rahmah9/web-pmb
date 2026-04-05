<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Berkas extends Model
{
    protected $table = 'berkas';
    protected $primaryKey = 'id_berkas';
    public $timestamps = false;

    protected $fillable = [
        'id_pendaftar',
        'jenis_berkas',
        'nama_file',
        'tanggal_upload'
    ];

    public function pendaftar()
    {
        return $this->belongsTo(Pendaftar::class, 'id_pendaftar');
    }
}
