@extends('layout')
@section('title', config("archive.sections.$section.label"))
@section('content')
<a class="back" href="{{ route('dashboard') }}">← Beranda</a>
<div class="section-heading">
    <h1>{{ config("archive.sections.$section.label") }}</h1>
    <a class="action" href="{{ route($section.'.create') }}"><x-icon name="plus" /> Tambah {{ config("archive.sections.$section.item") }}</a>
</div>
@include('master.feedback')
<div class="card">
    @include('master.lists.'.$section)
</div>
@endsection
