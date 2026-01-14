@extends('layouts.app')

@section('content')
<h3>Selamat Datang, {{ auth()->user()->name }}</h3>

<div class="alert alert-info">
    Informasi Asrama
</div>

<ul>
    <li>Kamar: {{ auth()->user()->penghuni->kamar->nama ?? '-' }}</li>
    <li>Tanggal Masuk: {{ auth()->user()->penghuni->tgl_masuk ?? '-' }}</li>
</ul>
@endsection
