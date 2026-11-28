@extends('layout')
@section('title', config("archive.sections.$key.label"))
@section('content')
<a class="back" href="{{ route('dashboard') }}">← Beranda</a>
<h1>{{ config("archive.sections.$key.label") }}</h1>
<div class="card">
@if($key === 'workspace')
    <dl><dt>Kode unit</dt><dd>{{ auth()->user()->unit->code }}</dd>
        <dt>Nama unit</dt><dd>{{ auth()->user()->unit->name }}</dd>
        <dt>Unit induk</dt><dd>{{ auth()->user()->unit->parent?->name ?? 'Unit teratas' }}</dd></dl>
@else
    <table>
        <thead><tr><th>Kode</th><th>Unit kerja</th><th>Jumlah pengguna</th></tr></thead>
        <tbody>
        @foreach($units as $unit)
            <tr><td data-label="Kode">{{ $unit->code }}</td><td data-label="Unit kerja">{{ $unit->name }}</td><td data-label="Jumlah pengguna">{{ $unit->users_count }}</td></tr>
        @endforeach
        </tbody>
    </table>
@endif
</div>
@endsection
