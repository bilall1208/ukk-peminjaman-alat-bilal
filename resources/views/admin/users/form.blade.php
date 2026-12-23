@extends('layouts.app')
@section('title', 'Pengguna')
@section('content')
@include('partials.judul', ['atas' => 'Admin / Kelola data', 'judul' => $user ? 'Kelola pengguna' : 'Tambah pengguna', 'sub' => 'Atur identitas, peran, dan status akun.'])
<div class="kartu" style="max-width:640px">
    <form method="POST" action="{{ $user ? route('admin.users.update', $user) : route('admin.users.store') }}">
        @csrf
        @if ($user) @method('PUT') @endif
        <div class="grid2">
            @include('partials.field', ['nama' => 'nama', 'label' => 'Nama *', 'nilai' => $user->nama ?? ''])
            @include('partials.field', ['nama' => 'username', 'label' => 'Username *', 'nilai' => $user->username ?? ''])
            <div class="field">
                <label for="role">Peran *</label>
                <select id="role" name="role">
                    @foreach (['peminjam', 'petugas', 'admin'] as $r)<option value="{{ $r }}" @selected(old('role', $user->role ?? '') == $r)>{{ ucfirst($r) }}</option>@endforeach
                </select>
            </div>
            <div class="field">
                <label for="status">Status *</label>
                <select id="status" name="status">
                    @foreach (['aktif', 'nonaktif'] as $s)<option value="{{ $s }}" @selected(old('status', $user->status ?? '') == $s)>{{ ucfirst($s) }}</option>@endforeach
                </select>
            </div>
            @include('partials.field', ['nama' => 'email', 'label' => 'Email *', 'tipe' => 'email', 'nilai' => $user->email ?? ''])
            @include('partials.field', ['nama' => 'no_hp', 'label' => 'No HP *', 'nilai' => $user->no_hp ?? ''])
        </div>
        <div class="field"><label for="alamat">Alamat *</label><textarea id="alamat" name="alamat">{{ old('alamat', $user->alamat ?? '') }}</textarea></div>
        @include('partials.field', ['nama' => 'password', 'label' => 'Kata sandi', 'tipe' => 'password', 'petunjuk' => 'Isi untuk membuat atau mengganti kata sandi'])
        <div class="aksi">
            @if ($user)
                <button form="hapus" class="btn merah">Hapus akun</button>
                @if ($user->status == 'aktif')<button form="nonaktif" class="btn">Nonaktifkan</button>@endif
            @endif
            <a href="{{ route('admin.users.index') }}" class="btn">Batal</a>
            <button class="btn biru">Simpan</button>
        </div>
    </form>
    @if ($user)
    <form id="hapus" method="POST" action="{{ route('admin.users.destroy', $user) }}" data-judul="Hapus data?" data-pesan="Jika data masih digunakan, penghapusan diblokir." data-tombol="Hapus data">@csrf @method('DELETE')</form>
    <form id="nonaktif" method="POST" action="{{ route('admin.users.nonaktifkan', $user) }}" data-judul="Nonaktifkan akun?" data-pesan="Pengguna tidak bisa masuk lagi." data-tombol="Nonaktifkan">@csrf @method('PATCH')</form>
    @endif
</div>
@endsection
