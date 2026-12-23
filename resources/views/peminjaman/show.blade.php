@extends('layouts.app')
@section('title', Auth::user()->role == 'petugas' ? 'Persetujuan' : 'Peminjaman')
@section('content')
@php
    $role = Auth::user()->role;
    $serah = $role == 'petugas' && $p->status == 'disetujui';
    $namaKondisi = ['baik' => 'Baik', 'rusak_ringan' => 'Rusak Ringan', 'rusak_berat' => 'Rusak Berat · praktik'];
@endphp
@include('partials.judul', [
    'atas' => $serah ? 'Petugas / Serah terima' : "$role / Detail peminjaman",
    'judul' => $serah ? 'Konfirmasi penyerahan' : ($role == 'petugas' ? 'Tinjau & serahkan alat' : 'Detail peminjaman'),
    'sub' => $p->kode_peminjaman . ' · ' . $p->user->nama . ' · diajukan ' . date('d/m/Y', strtotime($p->tanggal_pengajuan)),
])
<div class="dua">
    <div class="kartu">
        @include('partials.status', ['s' => $p->statusTampil()])
        <h2 style="margin-top:12px">{{ $serah ? 'Alat yang diserahkan' : 'Permintaan peminjaman' }}</h2>
        <div class="info"><span>Pinjam</span><b>@tgl($p->tanggal_pinjam)</b></div>
        <div class="info"><span>Rencana kembali</span><b>@tgl($p->tanggal_rencana_kembali)</b></div>
        <label>Keperluan peminjam</label>
        <textarea readonly rows="3">{{ $p->keperluan }}</textarea>
        @foreach ($p->detail->groupBy('id_alat') as $baris)
            <h2 style="margin:18px 0 6px">{{ $baris[0]->alat->kode_alat }} · {{ $baris[0]->alat->nama_alat }}</h2>
            @foreach ($baris as $d)
                <div class="info"><span>{{ $namaKondisi[$d->kondisi_pinjam] }}</span><b>{{ $d->jumlah }} diminta / {{ $d->alat->tersedia($d->kondisi_pinjam) }} tersedia</b></div>
            @endforeach
        @endforeach
    </div>
    <div class="kartu">
        @if ($serah)
            <h2>Cocokkan alat fisik</h2>
            <p class="kecil">Pastikan jumlah dan kondisi sesuai sebelum alat diterima peminjam.</p>
            <div class="catatan"><b>Stok diperiksa kembali</b>Jika stok masih cukup, stok dikurangi dan status menjadi Dipinjam. Jika tidak, transaksi dibatalkan dan alasannya ditampilkan.</div>
            <div class="aksi">
                <a href="{{ route('peminjaman.index', ['tab' => 'disetujui']) }}" class="btn">Kembali</a>
                <form method="POST" action="{{ route('peminjaman.serahkan', $p) }}" data-judul="Konfirmasi penyerahan?" data-pesan="Sistem memeriksa ulang stok dan mengurangi {{ $p->detail->sum('jumlah') }} unit." data-tombol="Serahkan alat" data-warna="biru">@csrf<button class="btn biru">Serahkan alat</button></form>
            </div>
        @elseif ($role == 'petugas' && $p->status == 'diajukan')
            <h2>1. Catat keputusan</h2>
            <p class="kecil">Periksa ketersediaan fisik sebelum memilih keputusan.</p>
            <form method="POST" action="{{ route('peminjaman.putuskan', $p) }}">
                @csrf
                <label for="catatan">Catatan keputusan</label>
                <textarea id="catatan" name="catatan" rows="3" placeholder="Tambahkan catatan untuk peminjam...">{{ old('catatan') }}</textarea>
                <small class="kecil">Wajib diisi jika menolak.</small>
                <div class="aksi"><button name="keputusan" value="ditolak" class="btn merah">Tolak</button><button name="keputusan" value="disetujui" class="btn biru">Setujui</button></div>
            </form>
            <h2 style="margin-top:20px">2. Serahkan alat</h2>
            <p class="kecil">Tersedia setelah status berubah menjadi Disetujui.</p>
            <button class="btn" disabled>Konfirmasi penyerahan</button>
            <div class="catatan"><b>Stok berubah saat penyerahan</b>Stok per kondisi divalidasi ulang sebelum dikurangi.</div>
        @else
            <h2>Status transaksi</h2>
            @if ($p->persetujuan)
                <div class="info"><span>Diproses oleh</span><b>{{ $p->persetujuan->petugas->nama }}</b></div>
                <div class="info"><span>Catatan</span><b>{{ $p->persetujuan->catatan }}</b></div>
            @else
                <p class="kecil">Belum ada keputusan petugas.</p>
            @endif
            <div class="aksi">
                <a href="{{ route('peminjaman.index') }}" class="btn">Kembali</a>
                @if ($role != 'petugas' && $p->status == 'diajukan')
                    <form method="POST" action="{{ route('peminjaman.batal', $p) }}" data-judul="Batalkan pengajuan?" data-pesan="Status menjadi Dibatalkan. Tidak ada perubahan stok." data-tombol="Batalkan pengajuan">@csrf<button class="btn merah">Batalkan</button></form>
                @endif
                @if ($role != 'petugas' && $p->statusTampil() == 'dipinjam')
                    <a class="btn biru" href="{{ route('pengembalian.create', ['peminjaman' => $p->id_peminjaman]) }}">Ajukan pengembalian</a>
                @endif
            </div>
        @endif
    </div>
</div>
@endsection
