@extends('layout')
@section('title', 'Akses aplikasi')
@section('content')
<h1>403</h1>
<p>Anda tidak memiliki izin untuk membuka halaman ini.</p>
<a href="{{ route('dashboard') }}">Kembali ke beranda</a>
@endsection
