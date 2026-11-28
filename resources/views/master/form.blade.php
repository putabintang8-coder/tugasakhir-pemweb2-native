@extends('layout')
@php($title = ($record->exists ? 'Ubah ' : 'Tambah ').config("archive.sections.$section.item"))
@section('title', $title)
@section('content')
<a class="back" href="{{ route($section) }}">← {{ config("archive.sections.$section.label") }}</a>
<h1>{{ $title }}</h1>
<div class="card editor">
    @include('master.feedback')
    <form method="post" action="{{ $record->exists ? route($section.'.update', $record) : route($section.'.store') }}">
        @csrf
        @if($record->exists) @method('PUT') @endif
        @include('master.fields.'.$section)
        <div class="form-actions"><button class="action">Simpan</button><a href="{{ route($section) }}">Batal</a></div>
    </form>
    @if($record->exists)
        <details class="delete-panel">
            <summary>Hapus {{ config("archive.sections.$section.item") }}</summary>
            <p>Hapus <strong>{{ $record->name }}</strong> secara permanen?</p>
            <form action="{{ route($section.'.destroy', $record) }}" method="post">
                @csrf @method('DELETE')
                <button class="danger">Ya, hapus</button>
            </form>
        </details>
    @endif
</div>
@endsection
