@extends('layouts.app')
@section('title', 'Log aktivitas')
@section('content')
@include('partials.judul', ['atas' => 'Admin / Audit', 'judul' => 'Log aktivitas', 'sub' => 'Telusuri jejak aktivitas, pengguna, waktu, dan alamat IP.'])
<div class="kartu"><b style="color:var(--biru)">Jejak audit hanya-baca</b><br><small class="kecil">Login, logout, dan perubahan transaksi dicatat otomatis beserta waktu dan alamat IP.</small></div>
<div class="kartu">
    <form class="filter">
        <input name="q" value="{{ request('q') }}" placeholder="Cari pengguna atau aktivitas...">
        <select name="jenis" data-kirim aria-label="Aktivitas">
            <option value="">Aktivitas</option>
            @foreach (['Login', 'Logout', 'Menambah', 'Memperbarui', 'Menghapus', 'Mengajukan', 'Membatalkan', 'Memutuskan', 'Menyerahkan', 'Memverifikasi'] as $j)<option @selected(request('jenis') == $j)>{{ $j }}</option>@endforeach
        </select>
        <input type="date" name="tanggal" value="{{ request('tanggal') }}" data-kirim aria-label="Tanggal">
    </form>
    <div class="scroll"><table>
        <tr><th>Waktu</th><th>Pengguna</th><th>Aktivitas</th><th>Alamat IP</th></tr>
        @foreach ($log as $l)
        <tr><td>@tgl($l->waktu) · {{ date('H.i', strtotime($l->waktu)) }}</td><td>{{ $l->user->username }}</td><td>{{ $l->aktivitas }}</td><td>{{ $l->ip_address }}</td></tr>
        @endforeach
    </table></div>
    @if ($log->isEmpty()) @include('partials.kosong') @endif
    {{ $log->links('partials.halaman') }}
</div>
@endsection
