@extends('layouts.app')
@section('title', 'Laporan')
@section('content')
@include('partials.judul', ['atas' => 'Petugas / Pelaporan', 'judul' => 'Laporan', 'sub' => 'Pilih jenis laporan, rentang tanggal, lalu cetak hasil.'])
<form class="kartu">
    <h2>Parameter laporan</h2>
    <div class="grid3">
        <div><label for="jenis">Jenis laporan</label>
            <select id="jenis" name="jenis">
                @foreach (['peminjaman' => 'Peminjaman', 'pengembalian' => 'Pengembalian', 'stok' => 'Stok/Kondisi Alat'] as $v => $l)<option value="{{ $v }}" @selected($jenis == $v)>{{ $l }}</option>@endforeach
            </select>
        </div>
        <div><label for="dari">Dari tanggal</label><input type="date" id="dari" name="dari" value="{{ $dari }}"></div>
        <div><label for="sampai">Sampai tanggal</label><input type="date" id="sampai" name="sampai" value="{{ $sampai }}"></div>
    </div>
    <button class="btn biru">Tampilkan</button>
    <button class="btn" formaction="{{ route('laporan.cetak') }}" formtarget="_blank">Cetak / Simpan PDF</button>
</form>
<div class="kartu">
    <div class="atas">SMK TI Pembangunan Kota Cimahi</div>
    <h2 style="margin-top:12px">{{ $judul }}</h2>
    <p class="kecil">@if ($jenis != 'stok') @tgl($dari) – @tgl($sampai) @else Stok per @tgl(today()) @endif · Disiapkan oleh {{ Auth::user()->nama }}</p>
    <div class="scroll">@include('partials.tabel_laporan')</div>
    @if ($data->isEmpty()) <p class="kosong">Tidak ada data pada periode ini.</p> @endif
    {{ $data->links('partials.halaman') }}
</div>
@endsection
