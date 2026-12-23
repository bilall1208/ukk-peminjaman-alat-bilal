@extends('layouts.app')
@section('title', 'Peminjaman')
@section('content')
@include('partials.judul', ['atas' => Auth::user()->role . ' / Pengajuan', 'judul' => 'Ajukan peminjaman', 'sub' => 'Pilih alat dan jumlah per kondisi. Stok diperiksa kembali saat pengajuan dikirim.'])
<form method="POST" action="{{ route('peminjaman.store') }}" class="dua lebar">
    @csrf
    <div class="kartu">
        <h2>1. Pilih alat</h2>
        @if (Auth::user()->role == 'admin')
        <div class="field"><label for="id_user">Peminjam *</label>
            <select id="id_user" name="id_user">@foreach ($peminjam as $u)<option value="{{ $u->id_user }}" @selected(old('id_user') == $u->id_user)>{{ $u->nama }}</option>@endforeach</select>
        </div>
        @endif
        <p class="kecil">Tambahkan satu atau beberapa alat dalam satu transaksi.</p>
        <select id="pilih" aria-label="Tambah alat" style="width:auto">
            <option value="">+ Tambah alat</option>
            @foreach ($alat as $a)<option value="{{ $a->id_alat }}">{{ $a->kode_alat }} · {{ $a->nama_alat }}</option>@endforeach
        </select>

        @foreach ($alat as $a)
        @php $dipilih = request('alat') == $a->id_alat || array_sum(old("qty.$a->id_alat", [])) > 0; @endphp
        <div class="item" id="item-{{ $a->id_alat }}" @if (!$dipilih) hidden @endif>
            <div class="baris"><b>{{ $a->kode_alat }} · {{ $a->nama_alat }}</b><button type="button" class="btn hapus">Hapus</button></div>
            @foreach (['baik' => ['Baik', 'teks-baik'], 'rusak_ringan' => ['Rusak Ringan', 'teks-ringan'], 'rusak_berat' => ['Rusak Berat', 'teks-berat']] as $k => [$l, $warna])
            @php $sisa = $a->tersedia($k); @endphp
            <div class="baris" style="margin-top:8px">
                <div><b class="{{ $warna }}">{{ $l }}</b><br><small class="kecil">Tersedia {{ $sisa }} unit {{ $k == 'rusak_berat' ? '• hanya praktik' : '' }}</small></div>
                <div class="stepper">
                    <button type="button" data-ubah="-1" aria-label="Kurangi">−</button>
                    <input type="number" min="0" max="{{ $sisa }}" name="qty[{{ $a->id_alat }}][{{ $k }}]" value="{{ old("qty.$a->id_alat.$k", 0) }}" aria-label="{{ $l }}">
                    <button type="button" data-ubah="1" aria-label="Tambah">+</button>
                </div>
            </div>
            @endforeach
        </div>
        @endforeach

        <div class="catatan kuning"><b>Khusus bongkar pasang</b>Untuk Rusak Berat, sebutkan praktik bongkar pasang di kolom keperluan.</div>
        <h2>2. Jadwal dan keperluan</h2>
        <div class="grid2">
            @include('partials.field', ['nama' => 'tanggal_pinjam', 'label' => 'Tanggal pinjam *', 'tipe' => 'date', 'nilai' => today()->toDateString()])
            @include('partials.field', ['nama' => 'tanggal_rencana_kembali', 'label' => 'Rencana kembali *', 'tipe' => 'date'])
        </div>
        <div class="field"><label for="keperluan">Keperluan *</label><textarea id="keperluan" name="keperluan" rows="3" required>{{ old('keperluan') }}</textarea>
            <small class="kecil">Teks bebas. Jelaskan penggunaan setiap kondisi jika berbeda.</small></div>
    </div>
    <div class="kartu">
        <h2>Ringkasan pengajuan</h2>
        <div class="info"><span>Jenis alat</span><b id="jenis">0 alat</b></div>
        <div class="info"><span>Total</span><b id="total">0 unit</b></div>
        <div class="info"><span>Tanggal pengajuan</span><b>@tgl(today())</b></div>
        <div class="info"><span>Status awal</span><b>Diajukan</b></div>
        <p class="kecil">Stok tidak berkurang sampai Petugas menyerahkan alat.</p>
        <div class="aksi"><a href="{{ route('peminjaman.index') }}" class="btn">Kembali</a><button id="kirim" class="btn biru">Kirim pengajuan</button></div>
    </div>
</form>
@push('script')
<script>
function hitung() {
    let jenis = 0, unit = 0;
    document.querySelectorAll('.item').forEach(item => {
        let n = 0;
        item.querySelectorAll('input').forEach(i => n += Number(i.value));
        if (n > 0) jenis++;
        unit += n;
    });
    document.getElementById('jenis').textContent = jenis + ' alat';
    document.getElementById('total').textContent = unit + ' unit';
    document.getElementById('kirim').disabled = unit == 0;
}
pilih.addEventListener('change', () => {
    if (pilih.value) document.getElementById('item-' + pilih.value).hidden = false;
    pilih.value = '';
});
document.querySelectorAll('[data-ubah]').forEach(tombol => tombol.addEventListener('click', () => {
    const input = tombol.parentElement.querySelector('input');
    input.value = Math.min(Number(input.max), Math.max(0, Number(input.value) + Number(tombol.dataset.ubah)));
    hitung();
}));
document.querySelectorAll('.hapus').forEach(tombol => tombol.addEventListener('click', () => {
    const item = tombol.closest('.item');
    item.querySelectorAll('input').forEach(i => i.value = 0);
    item.hidden = true;
    hitung();
}));
document.querySelectorAll('.item input').forEach(i => i.addEventListener('input', hitung));
hitung();
</script>
@endpush
@endsection
