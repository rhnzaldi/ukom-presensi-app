<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TblPegawai extends Model
{
    protected $table = 'TblPegawai';
    protected $primaryKey = 'NIP';
    public $keyType = 'string';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = ['NIP', 'Nama', 'Alamat', 'Tanggal_lahir', 'Kode_Divisi'];

    public function divisi()
    {
        return $this->belongsTo(TblDivisi::class, 'Kode_Divisi', 'Kode_divisi');
    }

    public function presensi()
    {
        return $this->hasMany(TblPresensi::class, 'NIP', 'NIP');
    }
}
