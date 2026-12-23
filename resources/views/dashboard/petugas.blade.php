<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Petugas</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="navbar">
        <h3>Dashboard Petugas</h3>
        <form method="POST" action="/logout">
            @csrf
            <button type="submit" class="btn-logout">Logout</button>
        </form>
    </div>

    <div class="content">
        <div class="box">
            <p>Selamat datang, {{ Auth::user()->nama }}</p>
        </div>
    </div>
</body>
</html>