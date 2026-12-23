@extends('layouts.app')
@section('title', 'Peminjaman')
@section('content')
@include('partials.judul', ['atas' => 'Transaksi', 'judul' => 'Peminjaman', 'sub' => 'Pantau status dan kelola koreksi data peminjaman.', 'link' => route('peminjaman.create'), 'tombol' => '+ Tambah transaksi'])
<div class="tab">
    @foreach (['' => 'Semua', 'diajukan' => 'Diajukan', 'disetujui' => 'Disetujui', 'dipinjam' => 'Dipinjam', 'selesai' => 'Selesai', 'ditolak' => 'Ditolak', 'dibatalkan' => 'Dibatalkan'] as $v => $l)
        <a class="btn {{ $tab == $v ? 'aktif' : '' }}" href="{{ route('peminjaman.index', ['tab' => $v]) }}">{{ $l }}</a>
    @endforeach
</div>
<div class="kartu">
    <form class="filter">
        <input name="q" value="{{ request('q') }}" placeholder="Cari kode atau peminjam...">
        <select name="tab" data-kirim aria-label="Status">
            <option value="">Status</option>
            @foreach (['diajukan', 'disetujui', 'dipinjam', 'selesai', 'ditolak', 'dibatalkan'] as $s)<option value="{{ $s }}" @selected($tab == $s)>{{ ucfirst($s) }}</option>@endforeach
        </select>
        <input type="date" name="tanggal" value="{{ request('tanggal') }}" data-kirim aria-label="Tanggal pinjam">
    </form>
    <div class="scroll"><table>
        <tr><th>Kode peminjaman</th><th>Peminjam</th><th>Tanggal pinjam</th><th>Rencana kembali</th><th>Status</th><th>Aksi</th></tr>
        @foreach ($data as $p)
        <tr>
            <td><a href="{{ route('peminjaman.show', $p) }}">{{ $p->kode_peminjaman }}</a></td><td>{{ $p->user->nama }}</td>
            <td>@tgl($p->tanggal_pinjam)</td><td>@tgl($p->tanggal_rencana_kembali)</td>
            <td>@include('partials.status', ['s' => $p->status])</td>
            <td><a href="{{ route('peminjaman.edit', $p) }}" class="btn">Kelola</a></td>
        </tr>
        @endforeach
    </table></div>
    @if ($data->isEmpty()) @include('partials.kosong') @endif
    {{ $data->links('partials.halaman') }}
</div>
@endsection
