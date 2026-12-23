@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
    <div class="box">
        <h2>Dashboard Admin</h2>
        <p>Selamat datang, {{ Auth::user()->nama }}</p>
    </div>
@endsection