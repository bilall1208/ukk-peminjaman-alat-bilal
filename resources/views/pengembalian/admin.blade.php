@extends('layouts.app')
@section('title', 'Pengembalian')
@section('content')
@include('partials.judul', ['atas' => 'Admin / Transaksi', 'judul' => 'Kelola pengembalian', 'sub' => 'Tambah, koreksi, atau hapus data dengan kontrol transaksi dan jejak audit.', 'link' => route('pengembalian.create'), 'tombol' => '+ Tambah pengembalian'])
<div class="kartu">
    @include('partials.filter_kembali')
    <div class="daftar">
        @foreach ($data as $k)
        <div class="baris">
            <div><b>{{ $k->kode }}</b><br><small class="kecil">{{ $k->peminjaman->kode_peminjaman }} · {{ $k->peminjaman->user->nama }}<br>@tgl($k->tanggal_kembali)</small></div>
            <div class="baris">
                @include('partials.status', ['s' => $k->status])
                @if ($k->status == 'proses')<a class="btn" href="{{ route('pengembalian.verifikasi', $k) }}">Periksa</a>@endif
                <a class="btn" href="{{ route('pengembalian.edit', $k) }}">Kelola</a>
            </div>
        </div>
        @endforeach
    </div>
    @if ($data->isEmpty()) @include('partials.kosong') @endif
    {{ $data->links('partials.halaman') }}
</div>
<div class="kartu"><b style="color:var(--biru)">Koreksi data dengan jejak audit</b><br><small class="kecil">Penghapusan yang merusak referensi diblokir. Stok tidak diedit langsung dari halaman ini.</small></div>
@endsection
