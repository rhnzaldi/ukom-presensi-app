@extends('layouts.app')

@section('title', 'Jumlah Pegawai per Divisi')

@section('content')
<div class="card">
    <div class="card-title">
        Jumlah Pegawai per Divisi
        <span style="font-weight:400; font-size:12px; color:#6b7280; margin-left:8px;">— Query 4b: Tampilkan jumlah pegawai di masing-masing divisi</span>
    </div>
    <table>
        <thead>
            <tr>
                <th style="width:40px;">No</th>
                <th>Kode Divisi</th>
                <th>Nama Divisi</th>
                <th>Pimpinan</th>
                <th style="text-align:center;">Jumlah Pegawai</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data as $i => $row)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $row->Kode_divisi }}</td>
                <td>{{ $row->Nama_divisi }}</td>
                <td>{{ $row->Pimpinan_divisi }}</td>
                <td style="text-align:center;"><span class="badge badge-green">{{ $row->jumlah_pegawai }} orang</span></td>
            </tr>
            @empty
            <tr><td colspan="5" style="text-align:center; color:#9ca3af; padding:16px;">Tidak ada data.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="tbl-footer">Total divisi: {{ count($data) }}</div>
</div>
@endsection
