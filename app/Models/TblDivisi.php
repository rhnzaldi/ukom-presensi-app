<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TblDivisi extends Model
{
    protected $table = 'TblDivisi';
    protected $primaryKey = 'Kode_divisi';
    public $keyType = 'string';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = ['Kode_divisi', 'Nama_divisi', 'Pimpinan_divisi'];

    public function pegawai()
    {
        return $this->hasMany(TblPegawai::class, 'Kode_Divisi', 'Kode_divisi');
    }
}
