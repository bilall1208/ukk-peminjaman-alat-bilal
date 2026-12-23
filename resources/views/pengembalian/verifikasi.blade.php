@extends('layouts.app')
@section('title', 'Pengembalian')
@section('content')
@include('partials.judul', ['atas' => 'Petugas / Pemeriksaan fisik', 'judul' => 'Verifikasi pengembalian', 'sub' => $k->kode . ' · ' . $k->peminjaman->kode_peminjaman . ' · ' . $k->peminjaman->user->nama])
@php $label = ['baik' => 'Baik', 'rusak_ringan' => 'Rusak Ringan', 'rusak_berat' => 'Rusak Berat', 'hilang' => 'Hilang']; @endphp
<div class="dua">
    <div class="kartu">
        @include('partials.status', ['s' => $k->status])
        @if ($k->status == 'proses')
        <form id="verifikasi" method="POST" action="{{ route('pengembalian.verifikasi', $k) }}">
            @csrf
            @foreach ($k->peminjaman->detail as $d)
                <h2 style="margin-top:14px">{{ $d->alat->kode_alat }} · {{ $d->alat->nama_alat }}</h2>
                <p class="kecil">Dipinjam {{ $d->jumlah }} unit kondisi {{ $label[$d->kondisi_pinjam] }}. Alokasikan setiap unit berdasarkan hasil pemeriksaan.</p>
                <div class="grid2">
                    @foreach ($label as $kon => $l)
                    <div class="field"><label>{{ $l }}</label>
                        <input type="number" min="0" max="{{ $d->jumlah }}" data-kondisi="{{ $kon }}" name="hasil[{{ $d->id_detail }}][{{ $kon }}]" value="{{ old("hasil.$d->id_detail.$kon", $kon == $d->kondisi_pinjam ? $d->jumlah : 0) }}">
                    </div>
                    @endforeach
                </div>
                <div class="field"><label>Keterangan item</label><textarea name="keterangan[{{ $d->id_detail }}]">{{ old("keterangan.$d->id_detail") }}</textarea></div>
            @endforeach
            <div class="field"><label>Catatan pengembalian</label><textarea name="catatan">{{ old('catatan') }}</textarea></div>
        </form>
        @else
            @foreach ($k->detail as $d)
                <div class="info"><span>{{ $d->alat->kode_alat }} · {{ $d->alat->nama_alat }}<br><small>{{ $d->keterangan }}</small></span><b>{{ $d->jumlah_dikembalikan }} · {{ $label[$d->kondisi_awal] }} → {{ $label[$d->kondisi_alat] }}</b></div>
            @endforeach
            <p>Catatan: {{ $k->catatan }}</p>
        @endif
    </div>
    <div class="kartu">
        <h2>Dampak verifikasi</h2>
        <div class="info"><span>Petugas</span><b>{{ $k->status == 'selesai' ? ($k->petugas->nama ?? '-') : Auth::user()->nama }}</b></div>
        <div class="info"><span>Tanggal kembali</span><b>@tgl($k->tanggal_kembali)</b></div>
        @if ($k->status == 'proses')
        <div class="info"><span>Unit dicatat / dipinjam</span><b><span id="dicatat">0</span> / {{ $k->peminjaman->detail->sum('jumlah') }}</b></div>
        <div class="info"><span>Kembali ke stok layak pakai</span><b id="layak">0</b></div>
        <div class="info"><span>Kembali ke stok praktik</span><b id="praktik">0</b></div>
        @endif
        <div class="info"><span>Keterlambatan</span><b>{{ $telat }} hari</b></div>
        <div class="info"><span>Denda</span><b>Rp{{ number_format($k->status == 'selesai' ? $k->denda : $denda, 0, ',', '.') }}</b></div>
        <div class="catatan"><b>Aturan stok</b>Kondisi Hilang tidak masuk stok. Rusak Berat tidak masuk stok layak pakai, hanya stok praktik.</div>
        <div class="aksi">
            <a href="{{ route('pengembalian.index') }}" class="btn">Kembali</a>
            @if ($k->status == 'proses')<button form="verifikasi" class="btn biru">Selesaikan verifikasi</button>@endif
        </div>
    </div>
</div>
@if ($k->status == 'proses')
@push('script')
<script>
function hitung() {
    const n = { baik: 0, rusak_ringan: 0, rusak_berat: 0, hilang: 0 };
    document.querySelectorAll('[data-kondisi]').forEach(i => n[i.dataset.kondisi] += Number(i.value));
    dicatat.textContent = n.baik + n.rusak_ringan + n.rusak_berat + n.hilang;
    layak.textContent = '+' + (n.baik + n.rusak_ringan);
    praktik.textContent = '+' + n.rusak_berat;
}
document.querySelectorAll('[data-kondisi]').forEach(i => i.addEventListener('input', hitung));
hitung();
</script>
@endpush
@endif
@endsection
