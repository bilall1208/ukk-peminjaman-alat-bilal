@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<div class="box">
<h2>Dashboard</h2>
<p>Selamat datang, {{ Auth::user()->nama }}. Silakan pilih menu di samping.</p>
</div>
@endsection
