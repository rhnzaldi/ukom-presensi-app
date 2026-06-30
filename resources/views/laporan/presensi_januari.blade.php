@extends('layouts.app')

@section('title', 'Laporan Presensi Januari 2018')

@section('content')
<div class="card">
    <div class="card-title">
        Laporan Presensi Januari 2018
        <span style="font-weight:400; font-size:12px; color:#6b7280; margin-left:8px;">— Query 4a: Berapa kali masing-masing pegawai melakukan presensi pada bulan Januari 2018</span>
    </div>
    <table>
        <thead>
            <tr>
                <th style="width:40px;">No</th>
                <th>NIP</th>
                <th>Nama Pegawai</th>
                <th style="text-align:center;">Jumlah Presensi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data as $i => $row)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $row->NIP }}</td>
                <td>{{ $row->Nama }}</td>
                <td style="text-align:center;"><span class="badge badge-blue">{{ $row->jumlah_presensi }} kali</span></td>
            </tr>
            @empty
            <tr><td colspan="4" style="text-align:center; color:#9ca3af; padding:16px;">Tidak ada data.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="tbl-footer">Total: {{ count($data) }} pegawai</div>
</div>
@endsection
