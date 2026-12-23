@extends('layouts.app')
@section('title', 'Katalog')
@section('content')
@include('partials.judul', ['atas' => 'Peminjam / Katalog', 'judul' => 'Katalog alat', 'sub' => 'Pilih alat praktik dan lihat stok yang tersedia per kondisi.'])
<div class="kartu">
    @include('partials.filter_alat')
    <div class="grid3">
        @foreach ($alat as $a)
        <div class="kartu" style="padding:11px;margin:0">
            @if ($a->foto)<img class="foto-besar" src="{{ asset('storage/' . $a->foto) }}" alt="{{ $a->nama_alat }}">@else<div class="foto-besar"></div>@endif
            <p class="atas">{{ $a->kode_alat }} / {{ $a->kategori->nama_kategori }}</p>
            <h2>{{ $a->nama_alat }}</h2>
            <p class="kecil">{{ $a->merk }} · {{ $a->spesifikasi }}</p>
            <small>{{ $a->lokasi }} · Total {{ $a->jumlah_total }} unit</small>
            @include('partials.stok', ['alat' => $a])
            <a href="{{ route('katalog.show', $a) }}" class="btn">Lihat detail</a>
        </div>
        @endforeach
    </div>
    @if ($alat->isEmpty()) @include('partials.kosong') @endif
    {{ $alat->links('partials.halaman') }}
</div>
@endsection
