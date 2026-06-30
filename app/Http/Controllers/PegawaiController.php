<?php

namespace App\Http\Controllers;

use App\Exports\PegawaiExport;
use App\Models\TblPegawai;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class PegawaiController extends Controller
{
    public function index()
    {
        return view('pegawai.index');
    }

    public function cari(Request $request)
    {
        $request->validate([
            'nip' => 'required|string|max:10',
        ]);

        $pegawai = TblPegawai::with('divisi')
            ->where('NIP', $request->nip)
            ->first();

        return view('pegawai.index', compact('pegawai'))->with('nip', $request->nip);
    }

    public function exportExcel($nip)
    {
        $pegawai = TblPegawai::find($nip);
        $filename = 'data-pegawai-' . $nip . '.xlsx';
        return Excel::download(new PegawaiExport($nip), $filename);
    }

    public function exportPdf($nip)
    {
        $pegawai = TblPegawai::with('divisi')->where('NIP', $nip)->first();

        if (!$pegawai) {
            abort(404, 'Data pegawai tidak ditemukan.');
        }

        $pdf = Pdf::loadView('exports.pegawai_pdf', compact('pegawai'));
        $pdf->setPaper('A4', 'portrait');
        return $pdf->download('data-pegawai-' . $nip . '.pdf');
    }
}
