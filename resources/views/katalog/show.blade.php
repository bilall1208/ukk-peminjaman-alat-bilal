@extends('layouts.app')
@section('title', 'Katalog')
@section('content')
@include('partials.judul', ['atas' => "Katalog / $alat->kode_alat", 'judul' => $alat->nama_alat, 'sub' => 'Informasi alat dan stok terkini untuk praktik.'])
<div class="dua">
    <div class="kartu">
        @if ($alat->foto)<img class="foto-besar tinggi" src="{{ asset('storage/' . $alat->foto) }}" alt="{{ $alat->nama_alat }}">@else<div class="foto-besar tinggi"></div>@endif
        <p class="kecil">{{ $alat->kode_alat }} · Foto referensi inventaris</p>
    </div>
    <div class="kartu">
        <h2>Informasi alat</h2>
        @foreach (['Kategori' => $alat->kategori->nama_kategori, 'Merek' => $alat->merk, 'Spesifikasi' => $alat->spesifikasi, 'Lokasi' => $alat->lokasi, 'Jumlah total' => "$alat->jumlah_total unit"] as $l => $v)
            <p><small class="kecil">{{ $l }}</small><br>{{ $v }}</p>
        @endforeach
        <b>Stok tersedia per kondisi</b>
        @include('partials.stok')
        <a href="{{ route('peminjaman.create', ['alat' => $alat->id_alat]) }}" class="btn biru">Tambahkan ke pengajuan</a>
    </div>
</div>
<div class="kartu"><b style="color:var(--biru)">Rusak Berat dapat dipinjam untuk praktik bongkar pasang</b><br><small class="kecil">Stok praktik dipisahkan dari stok alat layak pakai. Tuliskan tujuan praktik pada kolom keperluan saat mengajukan.</small></div>
@endsection
