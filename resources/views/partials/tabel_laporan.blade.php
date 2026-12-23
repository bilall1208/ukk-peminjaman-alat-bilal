<table>
@if ($jenis == 'stok')
    <tr><th>Kode & alat</th><th>Kategori</th><th>Total</th><th>Baik</th><th>Rusak Ringan</th><th>Rusak Berat</th><th>Stok tersedia</th></tr>
    @foreach ($data as $a)
    <tr><td>{{ $a->kode_alat }} · {{ $a->nama_alat }}</td><td>{{ $a->kategori->nama_kategori }}</td><td>{{ $a->jumlah_total }}</td><td>{{ $a->jumlah_baik }}</td><td>{{ $a->jumlah_rusak_ringan }}</td><td>{{ $a->jumlah_rusak_berat }}</td><td>{{ $a->stok_tersedia }}</td></tr>
    @endforeach
@elseif ($jenis == 'pengembalian')
    <tr><th>Kode</th><th>Kode pinjam</th><th>Tanggal kembali</th><th>Peminjam</th><th>Status</th><th>Denda</th></tr>
    @foreach ($data as $k)
    <tr><td>{{ $k->kode }}</td><td>{{ $k->peminjaman->kode_peminjaman }}</td><td>@tgl($k->tanggal_kembali)</td><td>{{ $k->peminjaman->user->nama }}</td><td>@include('partials.status', ['s' => $k->status])</td><td>Rp{{ number_format($k->denda, 0, ',', '.') }}</td></tr>
    @endforeach
@else
    <tr><th>Kode</th><th>Peminjam</th><th>Pinjam</th><th>Rencana kembali</th><th>Status</th></tr>
    @foreach ($data as $p)
    <tr><td>{{ $p->kode_peminjaman }}</td><td>{{ $p->user->nama }}</td><td>@tgl($p->tanggal_pinjam)</td><td>@tgl($p->tanggal_rencana_kembali)</td><td>@include('partials.status', ['s' => $p->status])</td></tr>
    @endforeach
@endif
</table>
