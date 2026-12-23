@extends('layouts.app')
@section('title', 'Peminjaman')
@section('content')
@include('partials.judul', ['atas' => 'Admin / Kelola data', 'judul' => 'Koreksi peminjaman', 'sub' => $p->kode_peminjaman])
<div class="kartu" style="max-width:640px">
    <form method="POST" action="{{ route('peminjaman.update', $p) }}">
        @csrf @method('PUT')
        <div class="grid2">
            <div class="field"><label>Kode peminjaman</label><input value="{{ $p->kode_peminjaman }}" readonly></div>
            <div class="field"><label for="id_user">Peminjam</label>
                <select id="id_user" name="id_user">@foreach ($peminjam as $u)<option value="{{ $u->id_user }}" @selected($p->id_user == $u->id_user)>{{ $u->nama }}</option>@endforeach</select>
            </div>
            @include('partials.field', ['nama' => 'tanggal_pinjam', 'label' => 'Tanggal pinjam', 'tipe' => 'date', 'nilai' => $p->tanggal_pinjam])
            @include('partials.field', ['nama' => 'tanggal_rencana_kembali', 'label' => 'Rencana kembali', 'tipe' => 'date', 'nilai' => $p->tanggal_rencana_kembali])
        </div>
        <div class="field"><label>Rincian dan kondisi alat</label>
            @foreach ($p->detail as $d)<input readonly value="{{ $d->alat->kode_alat }} · {{ $d->kondisi_pinjam }} {{ $d->jumlah }}">@endforeach
        </div>
        <div class="field"><label for="keperluan">Keperluan / alasan koreksi</label><textarea id="keperluan" name="keperluan" rows="3">{{ old('keperluan', $p->keperluan) }}</textarea></div>
        <div class="aksi">
            <button form="hapus" class="btn merah">Hapus transaksi</button>
            @if ($p->status == 'diajukan')<button form="batal" class="btn">Batalkan pengajuan</button>@endif
            <button class="btn biru">Simpan</button>
        </div>
    </form>
    <form id="hapus" method="POST" action="{{ route('peminjaman.destroy', $p) }}" data-judul="Hapus data?" data-pesan="Transaksi beserta rinciannya akan dihapus." data-tombol="Hapus data">@csrf @method('DELETE')</form>
    <form id="batal" method="POST" action="{{ route('peminjaman.batal', $p) }}" data-judul="Batalkan pengajuan?" data-pesan="Status menjadi Dibatalkan." data-tombol="Batalkan pengajuan">@csrf</form>
</div>
@endsection
