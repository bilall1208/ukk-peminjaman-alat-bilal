@extends('layouts.app')
@section('title', 'Pengembalian')
@section('content')
@include('partials.judul', ['atas' => Auth::user()->role . ' / Pengembalian', 'judul' => 'Ajukan pengembalian', 'sub' => 'Pilih peminjaman aktif, lalu bawa alat ke Petugas untuk diperiksa.'])
<div class="dua">
    <div class="kartu">
        <h2>Peminjaman aktif</h2>
        @if ($pilih)
            <form method="GET" action="{{ route('pengembalian.create') }}" class="field">
                <label for="peminjaman">Kode peminjaman *</label>
                <select id="peminjaman" name="peminjaman" onchange="this.form.submit()">
                    @foreach ($aktif as $p)<option value="{{ $p->id_peminjaman }}" @selected($p->id_peminjaman == $pilih->id_peminjaman)>{{ $p->kode_peminjaman }} · {{ $p->user->nama }}</option>@endforeach
                </select>
            </form>
            @foreach ($pilih->detail as $d)
                <div class="info"><span>Alat</span><b>{{ $d->alat->kode_alat }} · {{ $d->alat->nama_alat }}</b></div>
                <div class="info"><span>Jumlah dipinjam</span><b>{{ $d->jumlah }} unit · {{ ucwords(str_replace('_', ' ', $d->kondisi_pinjam)) }}</b></div>
            @endforeach
            <div class="info"><span>Rencana kembali</span><b>@tgl($pilih->tanggal_rencana_kembali)</b></div>
            <form method="POST" action="{{ route('pengembalian.store') }}">
                @csrf
                <input type="hidden" name="id_peminjaman" value="{{ $pilih->id_peminjaman }}">
                @include('partials.field', ['nama' => 'tanggal_kembali', 'label' => 'Tanggal kembali *', 'tipe' => 'date', 'nilai' => today()->toDateString()])
                <div class="catatan"><b>Menunggu pemeriksaan fisik</b>Pengembalian berstatus Proses sampai Petugas menyelesaikan verifikasi.</div>
                <div class="aksi"><a href="{{ route('peminjaman.index') }}" class="btn">Kembali</a><button class="btn biru">Ajukan pengembalian</button></div>
            </form>
        @else
            <p class="kosong">Tidak ada peminjaman aktif.</p>
        @endif
    </div>
    <div class="kartu">
        <h2>{{ Auth::user()->role == 'admin' ? 'Pengembalian terbaru' : 'Pengembalian saya' }}</h2>
        <div class="daftar">
            @forelse ($riwayat as $k)
            <div class="baris">
                <div><b>{{ $k->kode }}</b><br><small class="kecil">{{ $k->peminjaman->kode_peminjaman }} · {{ $k->peminjaman->ringkasan() }}
                    @if ($k->status == 'selesai') · Denda Rp{{ number_format($k->denda, 0, ',', '.') }} @endif</small></div>
                @include('partials.status', ['s' => $k->status])
            </div>
            @empty
            <p class="kosong">Belum ada pengembalian.</p>
            @endforelse
        </div>
        {{ $riwayat->appends(request()->query())->links('partials.halaman') }}
        <p class="kecil">Petugas akan mencatat hasil pemeriksaan setelah alat diterima.</p>
    </div>
</div>
@endsection
