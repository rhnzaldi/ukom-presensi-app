<?php

namespace App\Http\Controllers;

use App\Models\TblPegawai;
use App\Models\TblDivisi;
use App\Models\TblPresensi;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    /**
     * 4a: Tampilkan berapa kali masing-masing pegawai melakukan presensi pada bulan Januari 2018
     */
    public function presensiJanuari()
    {
        $data = DB::select("
            SELECT p.NIP, p.Nama, COUNT(*) AS jumlah_presensi
            FROM TblPresensi pr
            JOIN TblPegawai p ON pr.NIP = p.NIP
            WHERE MONTH(pr.Tanggal) = 1 AND YEAR(pr.Tanggal) = 2018
            GROUP BY p.NIP, p.Nama
            ORDER BY p.NIP
        ");

        return view('laporan.presensi_januari', compact('data'));
    }

    /**
     * 4b: Tampilkan jumlah pegawai di masing-masing divisi
     */
    public function jumlahPerDivisi()
    {
        $data = DB::select("
            SELECT d.Kode_divisi, d.Nama_divisi, d.Pimpinan_divisi, COUNT(p.NIP) AS jumlah_pegawai
            FROM TblDivisi d
            LEFT JOIN TblPegawai p ON d.Kode_divisi = p.Kode_Divisi
            GROUP BY d.Kode_divisi, d.Nama_divisi, d.Pimpinan_divisi
            ORDER BY d.Kode_divisi
        ");

        return view('laporan.jumlah_divisi', compact('data'));
    }

    /**
     * 4c: Tampilkan daftar pegawai yang alamatnya di Bogor
     */
    public function pegawaiBogor()
    {
        $data = TblPegawai::with('divisi')
            ->where('Alamat', 'LIKE', '%Bogor%')
            ->orderBy('NIP')
            ->get();

        return view('laporan.pegawai_bogor', compact('data'));
    }
}
