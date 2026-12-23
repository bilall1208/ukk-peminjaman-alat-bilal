@extends('layouts.app')
@section('title', 'Persetujuan')
@section('content')
@include('partials.judul', ['atas' => 'Petugas / Tinjauan', 'judul' => 'Persetujuan', 'sub' => 'Tinjau pengajuan, periksa stok fisik, dan catat keputusan.'])
<div class="tab">
    @foreach (['diajukan' => "Diajukan $diajukan", 'disetujui' => "Siap diserahkan $disetujui", 'riwayat' => 'Riwayat keputusan'] as $v => $l)
        <a class="btn {{ $tab == $v ? 'aktif' : '' }}" href="{{ route('peminjaman.index', ['tab' => $v]) }}">{{ $l }}</a>
    @endforeach
</div>
<div class="kartu">
    <form class="filter">
        <input type="hidden" name="tab" value="{{ $tab }}">
        <input name="q" value="{{ request('q') }}" placeholder="Cari kode atau peminjam...">
        <input type="date" name="tanggal" value="{{ request('tanggal') }}" data-kirim aria-label="Tanggal pinjam">
    </form>
    <div class="scroll"><table>
        <tr><th>Kode pengajuan</th><th>Peminjam</th><th>Tanggal pengajuan</th><th>Jumlah</th><th>Status</th><th>Aksi</th></tr>
        @foreach ($data as $p)
        <tr>
            <td>{{ $p->kode_peminjaman }}</td><td>{{ $p->user->nama }}</td><td>@tgl($p->tanggal_pengajuan)</td>
            <td>{{ $p->detail->sum('jumlah') }} unit</td>
            <td>@include('partials.status', ['s' => $p->status])</td>
            <td><a href="{{ route('peminjaman.show', $p) }}" class="btn">{{ $p->status == 'diajukan' ? 'Tinjau' : ($p->status == 'disetujui' ? 'Serahkan' : 'Detail') }}</a></td>
        </tr>
        @endforeach
    </table></div>
    @if ($data->isEmpty()) @include('partials.kosong') @endif
    {{ $data->links('partials.halaman') }}
</div>
@endsection
