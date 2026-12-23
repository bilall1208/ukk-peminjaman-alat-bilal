@extends('layouts.app')
@section('title', 'Pengembalian')
@section('content')
@include('partials.judul', ['atas' => 'Petugas / Transaksi', 'judul' => 'Pengembalian', 'sub' => 'Pantau pengembalian dan verifikasi kondisi fisik setiap alat.'])
<div class="tab">
    @foreach (['' => 'Semua', 'proses' => "Proses $proses", 'selesai' => 'Selesai'] as $v => $l)
        <a class="btn {{ request('status') == $v ? 'aktif' : '' }}" href="{{ route('pengembalian.index', ['status' => $v]) }}">{{ $l }}</a>
    @endforeach
</div>
<div class="kartu">
    @include('partials.filter_kembali')
    <div class="scroll"><table>
        <tr><th>Kode kembali</th><th>Kode pinjam</th><th>Peminjam</th><th>Tanggal kembali</th><th>Status</th><th>Aksi</th></tr>
        @foreach ($data as $k)
        <tr>
            <td>{{ $k->kode }}</td><td>{{ $k->peminjaman->kode_peminjaman }}</td><td>{{ $k->peminjaman->user->nama }}</td>
            <td>@tgl($k->tanggal_kembali)</td><td>@include('partials.status', ['s' => $k->status])</td>
            <td><a href="{{ route('pengembalian.verifikasi', $k) }}" class="btn">{{ $k->status == 'proses' ? 'Periksa' : 'Detail' }}</a></td>
        </tr>
        @endforeach
    </table></div>
    @if ($data->isEmpty()) @include('partials.kosong') @endif
    {{ $data->links('partials.halaman') }}
</div>
@endsection
