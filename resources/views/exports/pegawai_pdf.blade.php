<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Pegawai - {{ $pegawai->NIP }}</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            color: #111827;
            font-size: 13px;
            padding: 20px;
        }
        .header {
            text-align: center;
            border-bottom: 3px solid #2563eb;
            padding-bottom: 16px;
            margin-bottom: 24px;
        }
        .header h1 {
            font-size: 20px;
            font-weight: 700;
            color: #1e3a8a;
            margin: 0 0 4px 0;
        }
        .header p {
            color: #6b7280;
            font-size: 11px;
            margin: 0;
        }
        .section-title {
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #2563eb;
            margin: 20px 0 10px 0;
            padding-bottom: 4px;
            border-bottom: 1px solid #dbeafe;
        }
        table.info-table {
            width: 100%;
            border-collapse: collapse;
        }
        table.info-table tr td {
            padding: 9px 12px;
            border-bottom: 1px solid #f3f4f6;
            vertical-align: top;
        }
        table.info-table tr:last-child td { border-bottom: none; }
        table.info-table td:first-child {
            width: 35%;
            font-weight: 600;
            color: #374151;
            background: #f9fafb;
        }
        table.info-table td:last-child {
            color: #111827;
        }
        .footer {
            margin-top: 40px;
            font-size: 10px;
            color: #9ca3af;
            text-align: center;
            border-top: 1px solid #e5e7eb;
            padding-top: 12px;
        }
        .badge {
            display: inline-block;
            background: #dbeafe;
            color: #2563eb;
            padding: 2px 10px;
            border-radius: 50px;
            font-size: 11px;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>🏢 PT ABC &mdash; Data Pegawai</h1>
        <p>Sistem Manajemen Presensi | Dicetak pada: {{ now()->isoFormat('D MMMM YYYY, HH:mm') }} WIB</p>
    </div>

    <div class="section-title">Informasi Pegawai</div>

    <table class="info-table">
        <tr>
            <td>NIP</td>
            <td><strong>{{ $pegawai->NIP }}</strong></td>
        </tr>
        <tr>
            <td>Nama Lengkap</td>
            <td>{{ $pegawai->Nama }}</td>
        </tr>
        <tr>
            <td>Alamat</td>
            <td>{{ $pegawai->Alamat }}</td>
        </tr>
        <tr>
            <td>Tanggal Lahir</td>
            <td>{{ \Carbon\Carbon::parse($pegawai->Tanggal_lahir)->isoFormat('D MMMM YYYY') }}</td>
        </tr>
        <tr>
            <td>Divisi</td>
            <td>
                @if($pegawai->divisi)
                    <span class="badge">{{ $pegawai->divisi->Nama_divisi }}</span>
                    &nbsp; (Pimpinan: {{ $pegawai->divisi->Pimpinan_divisi }})
                @else
                    -
                @endif
            </td>
        </tr>
    </table>

    <div class="footer">
        Dokumen ini dicetak secara otomatis oleh Sistem Presensi PT ABC &mdash; UKOM Software Engineering 2025
    </div>
</body>
</html>
