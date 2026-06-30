@extends('layouts.app')

@section('title', 'Pencarian Data Pegawai')

@section('content')

{{-- Form Pencarian --}}
<div class="card">
    <div class="card-title">Pencarian Data Pegawai</div>
    <div class="card-body">
        <form action="{{ route('pegawai.cari') }}" method="POST">
            @csrf
            <label for="nip">Masukkan NIP :</label>
            <div class="form-row">
                <input
                    type="text"
                    id="nip"
                    name="nip"
                    placeholder="Contoh: 11234"
                    value="{{ old('nip', $nip ?? '') }}"
                    maxlength="10"
                    autofocus
                    autocomplete="off"
                >
                <button type="submit" class="btn btn-primary">Cari</button>
            </div>
            @error('nip')
                <div class="hint" style="color:#dc2626;">{{ $message }}</div>
            @enderror
            <div class="hint">NIP tersedia: 11234 · 11235 · 11236 · 11237 · 11238 · 11239</div>
        </form>
    </div>
</div>

{{-- Hasil Pencarian --}}
@if(isset($nip) && $nip && !isset($pegawai))
    <div class="error-msg">Data pegawai dengan NIP <strong>{{ $nip }}</strong> tidak ditemukan.</div>

@elseif(isset($pegawai) && $pegawai)
    <div class="card">
        <div class="card-title">Hasil Pencarian Data Pegawai</div>
        <div class="card-body">
            <div class="field-grid">
                <div>
                    <div class="field">
                        <label>Nama</label>
                        <input type="text" readonly value="{{ $pegawai->Nama }}">
                    </div>
                    <div class="field">
                        <label>Alamat</label>
                        <input type="text" readonly value="{{ $pegawai->Alamat }}">
                    </div>
                </div>
                <div>
                    <div class="field">
                        <label>Tanggal Lahir</label>
                        <input type="text" readonly value="{{ \Carbon\Carbon::parse($pegawai->Tanggal_lahir)->isoFormat('D MMMM YYYY') }}">
                    </div>
                    <div class="field">
                        <label>Divisi</label>
                        <input type="text" readonly value="{{ $pegawai->divisi ? $pegawai->divisi->Nama_divisi : '-' }}">
                    </div>
                </div>
            </div>
        </div>
        <div class="export-row">
            <a href="{{ route('export.excel', $pegawai->NIP) }}" class="btn btn-success">Export Excel</a>
            <a href="{{ route('export.pdf', $pegawai->NIP) }}" class="btn btn-danger">Export PDF</a>
        </div>
    </div>
@endif

@endsection
