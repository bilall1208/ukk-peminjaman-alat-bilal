@extends('layouts.app')
@section('title', 'Data Peminjaman')
@section('content')
<div class="box">
<h2>Data Peminjaman</h2>
@if (Auth::user()->role != 'petugas')<a href="{{ route('peminjaman.create') }}" class="btn-add">+ Ajukan Peminjaman</a><br><br>@endif
<table>
    <tr><th>Kode</th><th>Peminjam</th><th>Tgl Pinjam</th><th>Rencana Kembali</th><th>Status</th><th>Aksi</th></tr>
    @forelse ($data as $p)
    <tr>
        <td>{{ $p->kode_peminjaman }}</td><td>{{ $p->user->nama }}</td>
        <td>{{ $p->tanggal_pinjam }}</td><td>{{ $p->tanggal_rencana_kembali }}</td>
        <td><span class="badge">{{ $p->status }}</span></td>
        <td>
            <a href="{{ route('peminjaman.show', $p) }}" class="btn-add">Detail</a>
            @if (Auth::user()->role == 'admin')
                <a href="{{ route('peminjaman.edit', $p) }}" class="btn-edit">Edit</a>
                <form method="POST" action="{{ route('peminjaman.destroy', $p) }}" class="inline" onsubmit="return confirm('Hapus data ini?')">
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
