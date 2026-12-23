<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | Pinjam Alat</title>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
@php
    $user = Auth::user();
    $role = $user->role;
    // [route, label, ikon, pola menu aktif]
    $menu = [["$role.dashboard", 'Dasbor', 'rumah', "$role.dashboard"]];
    if ($role == 'admin') {
        array_push($menu,
            ['admin.users.index', 'Pengguna', 'orang', 'admin.users.*'],
            ['admin.kategori.index', 'Kategori', 'grid', 'admin.kategori.*'],
            ['admin.alat.index', 'Inventaris', 'kotak', 'admin.alat.*'],
            ['peminjaman.index', 'Peminjaman', 'papan', 'peminjaman.*'],
            ['pengembalian.index', 'Pengembalian', 'balik', 'pengembalian.*'],
            ['admin.log.index', 'Log aktivitas', 'denyut', 'admin.log.*']);
    } elseif ($role == 'petugas') {
        array_push($menu,
            ['peminjaman.index', 'Persetujuan', 'cek', 'peminjaman.*'],
            ['pengembalian.index', 'Pengembalian', 'balik', 'pengembalian.*'],
            ['laporan', 'Laporan', 'grafik', 'laporan*']);
    } else {
        array_push($menu,
            ['katalog', 'Katalog', 'kotak', 'katalog*'],
            ['peminjaman.index', 'Peminjaman', 'papan', 'peminjaman.*'],
            ['pengembalian.index', 'Pengembalian', 'balik', 'pengembalian.*']);
    }
@endphp
<aside class="sidebar">
    <div class="merek">
        <img src="{{ asset('img/logo.png') }}" alt="Logo">
        <div><b>Pinjam Alat</b><small>SMK TI Pembangunan</small></div>
    </div>
    <div class="label-menu">RUANG KERJA</div>
    <nav class="menu">
        @foreach ($menu as [$route, $label, $ikon, $pola])
            <a href="{{ route($route) }}" class="{{ request()->routeIs($pola) ? 'aktif' : '' }}">@include('partials.ikon', ['nama' => $ikon]) {{ $label }}</a>
        @endforeach
    </nav>
    <div class="akun">
        <b>{{ $user->nama }}</b><br><small class="kecil">{{ ucfirst($role) }} · SMK TI Pembangunan</small>
        <form method="POST" action="{{ route('logout') }}" data-judul="Keluar dari sistem?" data-pesan="Sesi diakhiri dan aktivitas logout dicatat." data-tombol="Keluar" data-warna="biru">
            @csrf
            <button>@include('partials.ikon', ['nama' => 'keluar']) Keluar</button>
        </form>
    </div>
</aside>
<div class="utama">
    <header class="topbar">
        <span>Ruang kerja &nbsp;/&nbsp; <b>@yield('title')</b></span>
        <span><span class="badge disetujui">{{ $role }}</span> • {{ $user->nama }}</span>
    </header>
    <main class="isi">
        @if (session('success'))<div class="alert sukses">{{ session('success') }}</div>@endif
        @if (session('error'))<div class="alert gagal">{{ session('error') }}</div>@endif
        @if ($errors->any())<div class="alert gagal">{{ implode(' ', $errors->all()) }}</div>@endif
        @yield('content')
    </main>
</div>
<dialog id="konfirmasi">
    <h2 id="k-judul"></h2>
    <p id="k-pesan"></p>
    <div class="aksi">
        <button type="button" class="btn" onclick="this.closest('dialog').close()">Kembali</button>
        <button type="button" id="k-ya"></button>
    </div>
</dialog>
<script src="{{ asset('js/app.js') }}"></script>
@stack('script')
</body>
</html>
