@extends('layouts.app')
@section('title', 'Peminjaman')
@section('content')
@include('partials.judul', ['atas' => 'Peminjam / Transaksi', 'judul' => 'Peminjaman saya', 'sub' => 'Lihat perkembangan pengajuan, jadwal, dan pengembalian alat Anda.', 'link' => route('peminjaman.create'), 'tombol' => '+ Ajukan peminjaman'])
<div class="kartu">
    <form class="filter">
        <input name="q" value="{{ request('q') }}" placeholder="Cari kode transaksi...">
        <select name="status" data-kirim aria-label="Status">
            <option value="">Status</option>
            @foreach (['diajukan', 'disetujui', 'dipinjam', 'selesai', 'ditolak', 'dibatalkan'] as $s)<option value="{{ $s }}" @selected(request('status') == $s)>{{ ucfirst($s) }}</option>@endforeach
        </select>
        <input type="date" name="tanggal" value="{{ request('tanggal') }}" data-kirim aria-label="Tanggal pinjam">
    </form>
    <div class="daftar">
        @foreach ($data as $p)
        <div class="baris">
            <div>
                <b>{{ $p->kode_peminjaman }}</b><br>
                <small class="kecil">{{ $p->ringkasan() }}<br>
                @if ($p->statusTampil() == 'proses') Pengembalian {{ $p->pengembalian->kode }} @else Rencana kembali @tgl($p->tanggal_rencana_kembali) @endif</small>
            </div>
            <div class="baris">
                @include('partials.status', ['s' => $p->statusTampil()])
                @if ($p->status == 'diajukan')
                    <form method="POST" action="{{ route('peminjaman.batal', $p) }}" data-judul="Batalkan pengajuan?" data-pesan="Status menjadi Dibatalkan. Tidak ada perubahan stok." data-tombol="Batalkan pengajuan">@csrf<button class="btn">Batalkan</button></form>
                @elseif ($p->statusTampil() == 'dipinjam')
                    <a class="btn" href="{{ route('pengembalian.create', ['peminjaman' => $p->id_peminjaman]) }}">Ajukan kembali</a>
                @endif
                <a class="btn" href="{{ route('peminjaman.show', $p) }}">{{ $p->statusTampil() == 'proses' ? 'Lihat status' : 'Detail' }}</a>
            </div>
        </div>
        @endforeach
    </div>
    @if ($data->isEmpty()) @include('partials.kosong') @endif
    {{ $data->links('partials.halaman') }}
</div>
@endsection
