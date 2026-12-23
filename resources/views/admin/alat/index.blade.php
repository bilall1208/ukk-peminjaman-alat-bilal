@extends('layouts.app')
@section('title', 'Inventaris')
@section('content')
@include('partials.judul', ['atas' => 'Data master / Inventaris', 'judul' => 'Inventaris alat', 'sub' => 'Kelola identitas, lokasi penyimpanan, dan stok berdasarkan kondisi.', 'link' => route('admin.alat.create'), 'tombol' => '+ Tambah alat'])
<div class="grid3">
    <div class="kartu stat"><div class="baris">Unit terdaftar</div><strong>{{ $total }}</strong><small class="kecil">Seluruh inventaris</small></div>
    <div class="kartu stat"><div class="baris">Tersedia layak pakai</div><strong>{{ $layak }}</strong><small class="kecil">Baik + Rusak Ringan</small></div>
    <div class="kartu stat"><div class="baris">Khusus praktik</div><strong>{{ $praktik }}</strong><small class="kecil">Rusak Berat</small></div>
</div>
<div class="kartu">
    @include('partials.filter_alat')
    <div class="scroll"><table>
        <tr><th>Foto</th><th>Alat / kode</th><th>Kategori / merek</th><th>Spesifikasi / lokasi</th><th>Total</th><th>Stok per kondisi</th><th>Aksi</th></tr>
        @foreach ($alat as $a)
        <tr>
            <td>@if ($a->foto)<img class="foto" src="{{ asset('storage/' . $a->foto) }}" alt="">@else<div class="foto"></div>@endif</td>
            <td><b>{{ $a->nama_alat }}</b><br><a href="{{ route('admin.alat.edit', $a) }}">{{ $a->kode_alat }}</a></td>
            <td><b>{{ $a->kategori->nama_kategori }}</b><br><small class="kecil">{{ $a->merk }}</small></td>
            <td>{{ $a->spesifikasi }}<br><small class="kecil">{{ $a->lokasi }}</small></td>
            <td><b>{{ $a->jumlah_total }}</b><br><small class="kecil">Tersedia {{ $a->stok_tersedia }}</small></td>
            <td style="white-space:nowrap">
                <b class="teks-baik">Baik {{ $a->jumlah_baik }}</b><br>
                <b class="teks-ringan">Rusak Ringan {{ $a->jumlah_rusak_ringan }}</b><br>
                <b class="teks-berat">Rusak Berat {{ $a->jumlah_rusak_berat }}</b>
            </td>
            <td><a href="{{ route('admin.alat.edit', $a) }}" class="btn">Kelola</a></td>
        </tr>
        @endforeach
    </table></div>
    @if ($alat->isEmpty()) @include('partials.kosong') @endif
    {{ $alat->links('partials.halaman') }}
</div>
@endsection
