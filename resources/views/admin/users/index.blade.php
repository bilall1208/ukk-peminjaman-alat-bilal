@extends('layouts.app')
@section('title', 'Pengguna')
@section('content')
@include('partials.judul', ['atas' => 'Data master', 'judul' => 'Pengguna', 'sub' => 'Kelola akun, peran, dan status akses pengguna.', 'link' => route('admin.users.create'), 'tombol' => '+ Tambah pengguna'])
<div class="grid3">
    <div class="kartu stat"><div class="baris">Pengguna</div><strong>{{ $total }}</strong></div>
    <div class="kartu stat"><div class="baris">Akun aktif</div><strong>{{ $aktif }}</strong></div>
    <div class="kartu stat"><div class="baris">Nonaktif</div><strong>{{ $total - $aktif }}</strong></div>
</div>
<div class="kartu">
    <form class="filter">
        <input name="q" value="{{ request('q') }}" placeholder="Cari nama atau username...">
        <select name="role" data-kirim aria-label="Peran">
            <option value="">Peran</option>
            @foreach (['admin', 'petugas', 'peminjam'] as $r)<option value="{{ $r }}" @selected(request('role') == $r)>{{ ucfirst($r) }}</option>@endforeach
        </select>
        <select name="status" data-kirim aria-label="Status">
            <option value="">Status</option>
            @foreach (['aktif', 'nonaktif'] as $s)<option value="{{ $s }}" @selected(request('status') == $s)>{{ ucfirst($s) }}</option>@endforeach
        </select>
    </form>
    <div class="scroll"><table>
        <tr><th>Nama</th><th>Username</th><th>Peran</th><th>Status</th><th>Aktivitas terakhir</th><th>Aksi</th></tr>
        @foreach ($users as $u)
        <tr>
            <td>{{ $u->nama }}</td><td>{{ $u->username }}</td><td>{{ ucfirst($u->role) }}</td>
            <td>@include('partials.status', ['s' => $u->status])</td>
            <td>@if ($u->terakhir) @tgl($u->terakhir) @else - @endif</td>
            <td><a href="{{ route('admin.users.edit', $u) }}" class="btn">Kelola</a></td>
        </tr>
        @endforeach
    </table></div>
    @if ($users->isEmpty()) @include('partials.kosong') @endif
    {{ $users->links('partials.halaman') }}
</div>
@endsection
