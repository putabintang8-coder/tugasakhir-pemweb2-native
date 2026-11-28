@extends('layout')
@section('title', 'Unggahan terlalu besar')
@section('content')
<h1>Unggahan terlalu besar</h1>
<p>Ukuran permintaan melampaui batas server. Batas berkas aplikasi adalah {{ config('archive.upload_limit_mb') }} MB.</p>
<a href="{{ route('archives.index') }}">Kembali ke daftar arsip</a>
@endsection
