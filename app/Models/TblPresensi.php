<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TblPresensi extends Model
{
    protected $table = 'TblPresensi';
    public $primaryKey = null;
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = ['Tanggal', 'NIP', 'Jam_Masuk', 'Jam_Pulang'];

    public function pegawai()
    {
        return $this->belongsTo(TblPegawai::class, 'NIP', 'NIP');
    }
}
