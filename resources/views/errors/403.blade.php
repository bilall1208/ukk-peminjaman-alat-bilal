<!DOCTYPE html>
<html lang="id">
<head><meta charset="utf-8"><title>Akses tidak tersedia</title><link rel="stylesheet" href="{{ asset('css/style.css') }}"></head>
<body>
<div class="kartu" style="max-width:450px;margin:80px auto">
    <h2>Akses tidak tersedia</h2>
    <p>Peran ini tidak memiliki izin untuk membuka halaman tersebut.</p>
    <a class="btn" href="{{ auth()->check() ? route(auth()->user()->role . '.dashboard') : route('login') }}">Kembali ke dasbor</a>
</div>
</body>
</html>
