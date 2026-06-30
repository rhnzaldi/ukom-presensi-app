@extends('layouts.app')

@section('title', 'Pegawai Beralamat di Bogor')

@section('content')
<div class="card">
    <div class="card-title">
        Pegawai Beralamat di Bogor
        <span style="font-weight:400; font-size:12px; color:#6b7280; margin-left:8px;">— Query 4c: Tampilkan daftar pegawai yang alamatnya di Bogor</span>
    </div>
    <table>
        <thead>
            <tr>
                <th style="width:40px;">No</th>
                <th>NIP</th>
                <th>Nama</th>
                <th>Alamat</th>
                <th>Tanggal Lahir</th>
                <th>Divisi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data as $i => $pegawai)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $pegawai->NIP }}</td>
                <td>{{ $pegawai->Nama }}</td>
                <td>{{ $pegawai->Alamat }}</td>
                <td>{{ \Carbon\Carbon::parse($pegawai->Tanggal_lahir)->isoFormat('D MMMM YYYY') }}</td>
                <td>{{ $pegawai->divisi ? $pegawai->divisi->Nama_divisi : '-' }}</td>
            </tr>
            @empty
            <tr><td colspan="6" style="text-align:center; color:#9ca3af; padding:16px;">Tidak ada pegawai beralamat di Bogor.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="tbl-footer">Ditemukan: {{ count($data) }} pegawai</div>
</div>
@endsection
