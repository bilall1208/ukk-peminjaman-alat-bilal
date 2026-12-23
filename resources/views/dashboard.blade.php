@extends('layouts.app')
@section('title', 'Dasbor')
@section('content')
@php
$teks = [
    'admin'    => ['Ringkasan operasional', 'Pantau inventaris dan aktivitas peminjaman di satu tempat.', 'INVENTARIS SEKOLAH', 'Kendali alat, dari pinjam hingga kembali.', 'Kelola inventaris', 'admin.alat.index'],
    'petugas'  => ['Ruang kerja petugas', 'Tinjau permintaan dan pastikan alat kembali dengan kondisi tercatat.', 'ANTREAN HARI INI', "$antrean pengajuan perlu ditinjau.", 'Tinjau pengajuan', 'peminjaman.index'],
    'peminjam' => ['Halo, ' . strtok(Auth::user()->nama, ' ') . '!', 'Temukan alat praktik dan pantau pengajuan Anda.', 'SIAP UNTUK PRAKTIK', 'Butuh alat untuk sesi berikutnya?', 'Jelajahi katalog', 'katalog'],
][$role];
$puncak = max(1, $tren->max('total'));
@endphp
@include('partials.judul', ['atas' => "Ruang kerja / $role", 'judul' => $teks[0], 'sub' => $teks[1]])

<div class="kartu spanduk">
    <div>
        <div class="atas">{{ $teks[2] }}</div>
        <h2>{{ $teks[3] }}</h2>
        <a href="{{ route($teks[5]) }}" class="btn biru">{{ $teks[4] }}</a>
    </div>
    <img src="{{ asset('img/ilustrasi.svg') }}" alt="">
</div>

<div class="grid4">
    @foreach ($kartu as [$nama, $angka, $ket, $ikon])
    <div class="kartu stat">
        <div class="baris">{{ $nama }} <span style="color:var(--biru)">@include('partials.ikon', ['nama' => $ikon])</span></div>
        <strong>{{ $angka }}</strong>
        <small class="kecil">{{ $ket }}</small>
    </div>
    @endforeach
</div>

<div class="{{ $role == 'peminjam' ? '' : 'dua' }}">
    @if ($role != 'peminjam')
    <div class="kartu">
        <h2>Tren peminjaman</h2>
        <p class="kecil">7 hari terakhir · transaksi per hari</p>
        <div class="tren">
            @foreach ($tren as $t)
                <div title="{{ $t['total'] }} transaksi">
                    <i class="{{ $t['total'] == $puncak ? 'puncak' : '' }}" style="height: {{ $t['total'] / $puncak * 100 }}px"></i>{{ $t['hari'] }}
                </div>
            @endforeach
        </div>
    </div>
    @endif
    <div class="kartu">
        <div class="baris">
            <h2>{{ $role == 'peminjam' ? 'Peminjaman saya' : 'Aktivitas terkini' }}</h2>
            <a href="{{ route($role == 'admin' ? 'admin.log.index' : 'peminjaman.index') }}">→</a>
        </div>
        <div class="daftar">
            @if ($role == 'admin')
                @foreach ($log as $l)
                <div class="baris"><div><b>{{ $l->aktivitas }}</b><br><small class="kecil">{{ $l->user->nama }} · {{ date('H.i', strtotime($l->waktu)) }}</small></div></div>
                @endforeach
            @else
                @forelse ($transaksi as $p)
                <div class="baris">
                    <div><b>{{ $p->kode_peminjaman }}</b><br><small class="kecil">{{ $role == 'petugas' ? $p->user->nama . ' · ' : '' }}{{ $p->ringkasan() }}</small></div>
                    @include('partials.status', ['s' => $p->statusTampil()])
                </div>
                @empty
                <p class="kosong">Belum ada peminjaman.</p>
                @endforelse
            @endif
        </div>
    </div>
</div>
@endsection
