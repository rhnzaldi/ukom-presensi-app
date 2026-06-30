<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Presensi PT ABC')</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Inter', sans-serif;
            font-size: 14px;
            background: #f3f4f6;
            color: #111827;
        }

        /* NAV */
        nav {
            background: #fff;
            border-bottom: 1px solid #e5e7eb;
            padding: 0 24px;
            display: flex;
            align-items: center;
            gap: 24px;
            height: 48px;
        }
        nav .brand { font-weight: 600; font-size: 15px; color: #111827; text-decoration: none; }
        nav a {
            color: #6b7280;
            text-decoration: none;
            font-size: 14px;
            padding: 4px 0;
        }
        nav a:hover, nav a.active { color: #2563eb; border-bottom: 2px solid #2563eb; }
        nav .sep { color: #e5e7eb; }

        /* LAYOUT */
        .container {
            max-width: 960px;
            margin: 24px auto;
            padding: 0 16px;
        }

        /* CARD */
        .card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 4px;
            margin-bottom: 16px;
        }
        .card-title {
            padding: 12px 16px;
            border-bottom: 1px solid #e5e7eb;
            font-weight: 600;
            font-size: 14px;
            color: #374151;
        }
        .card-body { padding: 16px; }

        /* FORM */
        label {
            display: block;
            font-weight: 500;
            font-size: 13px;
            color: #374151;
            margin-bottom: 4px;
        }
        input[type="text"] {
            border: 1px solid #d1d5db;
            border-radius: 4px;
            padding: 7px 10px;
            font-size: 14px;
            font-family: inherit;
            outline: none;
            width: 220px;
        }
        input[type="text"]:focus { border-color: #2563eb; box-shadow: 0 0 0 2px #dbeafe; }
        input[readonly] {
            background: #f9fafb;
            color: #374151;
            cursor: default;
            width: 100%;
        }

        .form-row { display: flex; align-items: flex-end; gap: 8px; margin-bottom: 4px; }

        /* FIELD */
        .field { margin-bottom: 12px; }
        .field:last-child { margin-bottom: 0; }
        .field-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }

        /* BUTTONS */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 7px 16px;
            font-size: 13px;
            font-family: inherit;
            font-weight: 500;
            border-radius: 4px;
            cursor: pointer;
            border: 1px solid transparent;
            text-decoration: none;
        }
        .btn-primary { background: #2563eb; color: #fff; border-color: #2563eb; }
        .btn-primary:hover { background: #1d4ed8; }
        .btn-success { background: #16a34a; color: #fff; border-color: #16a34a; }
        .btn-success:hover { background: #15803d; }
        .btn-danger  { background: #dc2626; color: #fff; border-color: #dc2626; }
        .btn-danger:hover  { background: #b91c1c; }

        /* TABLE */
        table { width: 100%; border-collapse: collapse; font-size: 13px; }
        th {
            background: #1e3a8a;
            color: #fff;
            padding: 9px 12px;
            text-align: left;
            font-weight: 600;
            font-size: 12px;
        }
        td { padding: 9px 12px; border-bottom: 1px solid #f3f4f6; color: #374151; }
        tr:last-child td { border-bottom: none; }
        tr:hover td { background: #f9fafb; }

        /* MISC */
        .error-msg { color: #dc2626; font-size: 13px; padding: 8px 12px; background: #fef2f2; border: 1px solid #fecaca; border-radius: 4px; margin-bottom: 12px; }
        .export-row { display: flex; gap: 8px; padding: 12px 16px; border-top: 1px solid #e5e7eb; background: #f9fafb; }
        .hint { font-size: 12px; color: #9ca3af; margin-top: 4px; }
        .badge { display: inline-block; padding: 2px 8px; border-radius: 2px; font-size: 12px; font-weight: 500; }
        .badge-blue { background: #dbeafe; color: #1d4ed8; }
        .badge-green { background: #dcfce7; color: #15803d; }
        .tbl-footer { padding: 8px 12px; font-size: 12px; color: #6b7280; border-top: 1px solid #e5e7eb; background: #f9fafb; }
    </style>
</head>
<body>

<nav>
    <a href="{{ route('pegawai.index') }}" class="brand">Sistem Presensi PT ABC</a>
    <span class="sep">|</span>
    <a href="{{ route('pegawai.index') }}" class="{{ request()->routeIs('pegawai.*') ? 'active' : '' }}">Pencarian Pegawai</a>
    <a href="{{ route('laporan.presensi') }}" class="{{ request()->routeIs('laporan.presensi') ? 'active' : '' }}">Presensi Jan 2018</a>
    <a href="{{ route('laporan.divisi') }}" class="{{ request()->routeIs('laporan.divisi') ? 'active' : '' }}">Jumlah per Divisi</a>
    <a href="{{ route('laporan.bogor') }}" class="{{ request()->routeIs('laporan.bogor') ? 'active' : '' }}">Pegawai Bogor</a>
</nav>

<div class="container">
    @yield('content')
</div>

</body>
</html>
