@extends('layouts.app')
@section('title', 'Inventaris')
@section('content')
@include('partials.judul', ['atas' => 'Admin / Kelola data', 'judul' => $alat ? 'Kelola alat' : 'Tambah alat', 'sub' => 'Identitas, lokasi, foto, dan jumlah per kondisi.'])
<div class="kartu" style="max-width:640px">
    <form method="POST" enctype="multipart/form-data" action="{{ $alat ? route('admin.alat.update', $alat) : route('admin.alat.store') }}">
        @csrf
        @if ($alat) @method('PUT') @endif
        <div class="grid2">
            @include('partials.field', ['nama' => 'kode_alat', 'label' => 'Kode alat *', 'nilai' => $alat->kode_alat ?? '', 'petunjuk' => 'ALT-001'])
            @include('partials.field', ['nama' => 'nama_alat', 'label' => 'Nama alat *', 'nilai' => $alat->nama_alat ?? ''])
            <div class="field">
                <label for="id_kategori">Kategori *</label>
                <select id="id_kategori" name="id_kategori">
                    <option value="">Pilih kategori</option>
                    @foreach ($kategori as $k)<option value="{{ $k->id_kategori }}" @selected(old('id_kategori', $alat->id_kategori ?? '') == $k->id_kategori)>{{ $k->nama_kategori }}</option>@endforeach
                </select>
            </div>
            @include('partials.field', ['nama' => 'merk', 'label' => 'Merek *', 'nilai' => $alat->merk ?? ''])
        </div>
        @include('partials.field', ['nama' => 'lokasi', 'label' => 'Lokasi *', 'nilai' => $alat->lokasi ?? ''])
        @include('partials.field', ['nama' => 'spesifikasi', 'label' => 'Spesifikasi *', 'nilai' => $alat->spesifikasi ?? ''])
        <div class="field">
            <label for="foto">Foto alat (maks. 2 MB)</label>
            @if ($alat?->foto)<img class="foto" src="{{ asset('storage/' . $alat->foto) }}" alt="">@endif
            <input type="file" id="foto" name="foto" accept="image/*">
        </div>
        <div class="field"><label for="total">Jumlah total (otomatis)</label><input id="total" value="{{ $alat->jumlah_total ?? 0 }}" readonly></div>
        <div class="grid3">
            @foreach (['baik' => 'Baik', 'rusak_ringan' => 'Rusak Ringan', 'rusak_berat' => 'Rusak Berat'] as $k => $l)
            <div class="field">
                <label for="jumlah_{{ $k }}">{{ $l }}</label>
                <input type="number" min="0" class="hitung" id="jumlah_{{ $k }}" name="jumlah_{{ $k }}" value="{{ old("jumlah_$k", $alat->{"jumlah_$k"} ?? 0) }}">
            </div>
            @endforeach
        </div>
        <div class="aksi">
            @if ($alat)<button form="hapus" class="btn merah">Hapus alat</button>@endif
            <a href="{{ route('admin.alat.index') }}" class="btn">Batal</a>
            <button class="btn biru">Simpan</button>
        </div>
    </form>
    @if ($alat)
    <form id="hapus" method="POST" action="{{ route('admin.alat.destroy', $alat) }}" data-judul="Hapus data?" data-pesan="Jika data masih digunakan, penghapusan diblokir." data-tombol="Hapus data">@csrf @method('DELETE')</form>
    @endif
</div>
@push('script')
<script>
const kotak = document.querySelectorAll('.hitung');
const jumlahkan = () => total.value = [...kotak].reduce((t, i) => t + Number(i.value), 0);
kotak.forEach(i => i.addEventListener('input', jumlahkan));
jumlahkan();
</script>
@endpush
@endsection
