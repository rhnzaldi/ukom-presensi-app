<?php

namespace App\Exports;

use App\Models\TblPegawai;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PegawaiExport implements FromCollection, WithHeadings, WithStyles
{
    protected $nip;

    public function __construct($nip)
    {
        $this->nip = $nip;
    }

    public function collection()
    {
        $pegawai = TblPegawai::with('divisi')->where('NIP', $this->nip)->first();

        if (!$pegawai) {
            return collect([]);
        }

        return collect([[
            $pegawai->NIP,
            $pegawai->Nama,
            $pegawai->Alamat,
            \Carbon\Carbon::parse($pegawai->Tanggal_lahir)->isoFormat('D MMMM YYYY'),
            $pegawai->divisi ? $pegawai->divisi->Nama_divisi : '-',
        ]]);
    }

    public function headings(): array
    {
        return ['NIP', 'Nama', 'Alamat', 'Tanggal Lahir', 'Divisi'];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '4472C4'],
                ],
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            ],
        ];
    }
}
