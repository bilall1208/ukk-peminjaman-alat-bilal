@extends('layouts.app')
@section('title', 'Kategori')
@section('content')
@include('partials.judul', ['atas' => 'Admin / Kelola data', 'judul' => $kategori ? 'Kelola kategori' : 'Tambah kategori', 'sub' => 'Nama dan keterangan kategori.'])
<div class="kartu" style="max-width:520px">
    <form method="POST" action="{{ $kategori ? route('admin.kategori.update', $kategori) : route('admin.kategori.store') }}">
        @csrf
        @if ($kategori) @method('PUT') @endif
        @include('partials.field', ['nama' => 'nama_kategori', 'label' => 'Nama kategori *', 'nilai' => $kategori->nama_kategori ?? ''])
        @include('partials.field', ['nama' => 'keterangan', 'label' => 'Keterangan', 'nilai' => $kategori->keterangan ?? ''])
        <div class="aksi">
            @if ($kategori)<button form="hapus" class="btn merah">Hapus kategori</button>@endif
            <a href="{{ route('admin.kategori.index') }}" class="btn">Batal</a>
            <button class="btn biru">Simpan</button>
        </div>
    </form>
    @if ($kategori)
    <form id="hapus" method="POST" action="{{ route('admin.kategori.destroy', $kategori) }}" data-judul="Hapus data?" data-pesan="Jika data masih digunakan, penghapusan diblokir." data-tombol="Hapus data">@csrf @method('DELETE')</form>
    @endif
</div>
@endsection
