<form class="filter">
    <input name="q" value="{{ request('q') }}" placeholder="Cari nama, kode, atau merek...">
    <select name="kategori" data-kirim aria-label="Kategori">
        <option value="">Kategori</option>
        @foreach ($kategori as $k)<option value="{{ $k->id_kategori }}" @selected(request('kategori') == $k->id_kategori)>{{ $k->nama_kategori }}</option>@endforeach
    </select>
    <select name="kondisi" data-kirim aria-label="Kondisi">
        <option value="">Kondisi</option>
        @foreach (['baik' => 'Baik', 'rusak_ringan' => 'Rusak Ringan', 'rusak_berat' => 'Rusak Berat'] as $v => $l)<option value="{{ $v }}" @selected(request('kondisi') == $v)>{{ $l }}</option>@endforeach
    </select>
</form>
