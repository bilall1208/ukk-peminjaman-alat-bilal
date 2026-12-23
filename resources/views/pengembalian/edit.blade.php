@extends('layouts.app')
@section('title', 'Pengembalian')
@section('content')
@include('partials.judul', ['atas' => 'Admin / Kelola data', 'judul' => 'Koreksi pengembalian', 'sub' => $k->kode])
<div class="kartu" style="max-width:640px">
    <form method="POST" action="{{ route('pengembalian.update', $k) }}">
        @csrf @method('PUT')
        <div class="grid2">
            <div class="field"><label>Kode peminjaman</label><input readonly value="{{ $k->peminjaman->kode_peminjaman }}"></div>
            @include('partials.field', ['nama' => 'tanggal_kembali', 'label' => 'Tanggal kembali', 'tipe' => 'date', 'nilai' => $k->tanggal_kembali])
        </div>
        <div class="field"><label>Petugas / status</label><input readonly value="{{ $k->petugas->nama ?? 'Belum ada' }} · {{ ucfirst($k->status) }}"></div>
        <div class="field"><label>Rincian pemeriksaan</label>
            @forelse ($k->detail as $d)<input readonly value="{{ $d->alat->kode_alat }} · {{ $d->jumlah_dikembalikan }} {{ $d->kondisi_alat }}">@empty<input readonly value="Belum diperiksa">@endforelse
        </div>
        <div class="field"><label for="catatan">Catatan / alasan koreksi</label><textarea id="catatan" name="catatan">{{ old('catatan', $k->catatan) }}</textarea></div>
        <div class="aksi"><button form="hapus" class="btn merah">Hapus catatan</button><button class="btn biru">Simpan koreksi</button></div>
    </form>
    <form id="hapus" method="POST" action="{{ route('pengembalian.destroy', $k) }}" data-judul="Hapus data?" data-pesan="Hanya data berstatus Proses yang bisa dihapus." data-tombol="Hapus data">@csrf @method('DELETE')</form>
</div>
@endsection
