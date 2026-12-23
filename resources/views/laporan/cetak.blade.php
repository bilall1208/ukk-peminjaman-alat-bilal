<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>{{ $judul }}</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <style>body { background:#fff; padding:32px; } .badge { background:none; color:inherit; padding:0; font-weight:400; font-size:13px; } @page { margin:12mm; }</style>
</head>
<body onload="window.print()">
    <div class="merek" style="border-bottom:1px solid var(--garis);padding-bottom:16px">
        <img src="{{ asset('img/logo.png') }}" alt="Logo" style="width:48px">
        <div><b style="font-size:17px">SMK TI Pembangunan Kota Cimahi</b><small>Sistem Peminjaman Alat</small></div>
    </div>
    <h1 style="font-size:28px">{{ $judul }}</h1>
    <p class="kecil">@if ($jenis != 'stok') Periode @tgl($dari) – @tgl($sampai) @else Per @tgl(today()) @endif · Dicetak oleh {{ Auth::user()->nama }}</p>
    @include('partials.tabel_laporan')
    <p class="kecil">{{ $jenis == 'stok' ? 'Rusak Berat hanya untuk praktik bongkar pasang.' : 'Data sesuai filter periode.' }}</p>
</body>
</html>
