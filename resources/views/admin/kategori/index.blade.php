@extends('layouts.app')
@section('title', 'Kategori')
@section('content')
@include('partials.judul', ['atas' => 'Data master', 'judul' => 'Kategori', 'sub' => 'Atur pengelompokan alat agar inventaris mudah ditemukan.', 'link' => route('admin.kategori.create'), 'tombol' => '+ Tambah kategori'])
<div class="kartu">
    <form class="filter">
        <input name="q" value="{{ request('q') }}" placeholder="Cari nama kategori...">
        <select name="urut" data-kirim aria-label="Urutkan">
            <option value="">Urutkan</option>
            <option value="nama" @selected(request('urut') == 'nama')>Nama</option>
            <option value="alat" @selected(request('urut') == 'alat')>Jumlah alat</option>
        </select>
    </form>
    <div class="scroll"><table>
        <tr><th>Kategori</th><th>Keterangan</th><th>Jumlah alat</th><th>Aksi</th></tr>
        @foreach ($kategori as $k)
        <tr><td>{{ $k->nama_kategori }}</td><td>{{ $k->keterangan }}</td><td>{{ $k->alat_count }} alat</td><td><a href="{{ route('admin.kategori.edit', $k) }}" class="btn">Kelola</a></td></tr>
        @endforeach
    </table></div>
    @if ($kategori->isEmpty()) @include('partials.kosong') @endif
    {{ $kategori->links('partials.halaman') }}
</div>
@endsection
