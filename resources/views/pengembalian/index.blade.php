@extends('layouts.app')
@section('title', 'Data Pengembalian')
@section('content')
<div class="box">
<h2>Data Pengembalian</h2>
<table>
    <tr><th>Kode</th><th>Peminjam</th><th>Tgl Kembali</th><th>Status</th><th>Denda</th><th>Aksi</th></tr>
    @forelse ($data as $k)
    <tr>
        <td>{{ $k->peminjaman->kode_peminjaman }}</td><td>{{ $k->peminjaman->user->nama }}</td>
        <td>{{ $k->tanggal_kembali }}</td><td><span class="badge">{{ $k->status }}</span></td>
        <td>Rp{{ number_format($k->denda, 0, ',', '.') }}</td>
        <td>
            @if (Auth::user()->role != 'peminjam')
                <a href="{{ route('pengembalian.verifikasi', $k) }}" class="btn-add">{{ $k->status == 'proses' ? 'Verifikasi' : 'Detail' }}</a>
            @endif
            @if (Auth::user()->role == 'admin')
                <a href="{{ route('pengembalian.edit', $k) }}" class="btn-edit">Edit</a>
                <form method="POST" action="{{ route('pengembalian.destroy', $k) }}" class="inline" onsubmit="return confirm('Hapus data ini?')">
                    @csrf @method('DELETE')<button class="btn-hapus">Hapus</button>
                </form>
            @endif
        </td>
    </tr>
    @empty
    <tr><td colspan="6">Belum ada data.</td></tr>
    @endforelse
</table>
{{ $data->links() }}
</div>
@endsection
