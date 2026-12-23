<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk | Pinjam Alat</title>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
<div class="login">
    <section class="login-kiri">
        <div class="merek">
            <img src="{{ asset('img/logo.png') }}" alt="Logo">
            <div><b>SMK TI Pembangunan</b>Kota Cimahi</div>
        </div>
        <div>
            <small><b>PORTAL SARANA PRAKTIK</b></small>
            <h1>Sistem<br>Peminjaman Alat</h1>
            <span>SMK TI Pembangunan Kota Cimahi</span>
        </div>
        <img class="hias" src="{{ asset('img/ilustrasi.svg') }}" alt="">
        <small><b>UKK 2026/2027 &nbsp;/&nbsp; REKAYASA PERANGKAT LUNAK</b></small>
    </section>
    <section class="login-kanan">
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="atas">Akses sistem</div>
            <h1>Masuk ke akun</h1>
            <p class="kecil">Gunakan akun yang diberikan oleh sekolah.</p>
            @if (session('error') || $errors->any())
                <div class="alert gagal"><b>Tidak dapat masuk</b><br>{{ session('error') ?? 'Username dan kata sandi wajib diisi.' }}</div>
            @endif
            <div class="field">
                <label for="username">Username</label>
                <input id="username" name="username" value="{{ old('username') }}" placeholder="Masukkan username" required autofocus>
            </div>
            <div class="field">
                <label for="password">Kata sandi</label>
                <div class="sandi">
                    <input type="password" id="password" name="password" placeholder="Masukkan kata sandi" required>
                    <button type="button" aria-label="Tampilkan kata sandi"
                        onclick="password.type = password.type == 'password' ? 'text' : 'password'">@include('partials.ikon', ['nama' => 'mata'])</button>
                </div>
            </div>
            <button class="btn biru" style="width:100%">Masuk</button>
            <hr style="border:0;border-top:1px solid var(--garis);margin:16px 0">
            <small class="kecil">Butuh bantuan? Hubungi administrator sekolah.</small>
        </form>
    </section>
</div>
</body>
</html>
