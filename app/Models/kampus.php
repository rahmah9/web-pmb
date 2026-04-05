<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kampus extends Model
{
    protected $table = 'kampus';
    protected $primaryKey = 'id_kampus';
    public $timestamps = false;

    protected $fillable = ['nama_kampus'];

    public function pendaftar()
    {
        return $this->hasMany(Pendaftar::class, 'id_kampus');
    }
}
