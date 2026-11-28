@extends('layout')
@php($title = $archive->exists ? 'Ubah arsip' : 'Tambah arsip')
@section('title', $title)
@section('content')
<a class="back" href="{{ $archive->exists ? route('archives.show', $archive) : route('archives.index') }}">← {{ $archive->exists ? 'Detail arsip' : 'Daftar arsip' }}</a>
<h1>{{ $title }}</h1>
<div class="card editor">
    @include('master.feedback')
    <form method="post" enctype="multipart/form-data" action="{{ $archive->exists ? route('archives.update', $archive) : route('archives.store') }}">
        @csrf
        @if($archive->exists) @method('PUT') @endif
        <fieldset><legend>Identitas arsip</legend>
        <x-field name="title" label="Judul arsip" :value="$archive->title" maxlength="255" required />
        <label for="description">Deskripsi</label>
        <textarea name="description" id="description" rows="3" required maxlength="16000">{{ is_string(old('description', $archive->description)) ? old('description', $archive->description) : '' }}</textarea>
        <div class="field-grid">
        <x-field type="date" name="archive_date" label="Tanggal arsip" :value="$archive->archive_date?->toDateString() ?? today()->toDateString()" required />
        <x-select-field name="classification_id" label="Klasifikasi" :value="$archive->classification_id" placeholder="Pilih klasifikasi"
            :options="$classifications->mapWithKeys(fn ($item) => [$item->id => $item->code.' · '.$item->name])" required />
        </div></fieldset>
        <fieldset><legend>Pengelolaan dan akses</legend>
        <div class="field-grid">
        @can('assignUnit', App\Models\Archive::class)
            <x-select-field name="unit_id" label="Unit pengolah" :value="$archive->unit_id" placeholder="Pilih unit kerja"
                :options="$units->mapWithKeys(fn ($unit) => [$unit->id => $unit->code.' · '.$unit->name])" required />
        @else
            <p>Unit pengolah · {{ auth()->user()->unit->name }}</p>
            <input type="hidden" name="unit_id" value="{{ auth()->user()->unit_id }}">
        @endcan
        <x-select-field name="confidentiality" label="Kerahasiaan" :value="$archive->confidentiality"
            :options="['publik' => 'Publik', 'internal' => 'Internal', 'rahasia' => 'Rahasia']" required />
        </div></fieldset>
        <fieldset><legend>Penyimpanan</legend>
        <x-select-field name="archive_type" label="Jenis arsip" :value="$archive->archive_type"
            :options="['digital' => 'Digital', 'fisik' => 'Fisik']" required />
        <div data-location-field><x-field name="physical_location" label="Lokasi penyimpanan (wajib untuk arsip fisik)" :value="$archive->physical_location" maxlength="150" /></div>
        <div class="upload-box"><label for="file"><x-icon name="file" /> Berkas arsip</label>
        <input data-has-file="{{ $archive->exists && $archive->currentFile ? 'true' : 'false' }}" type="file" id="file" name="file" accept=".pdf,.docx,.xlsx,.jpg,.jpeg,.png" aria-describedby="upload-help">
        <p id="upload-help">PDF, DOCX, XLSX, JPG, atau PNG hingga {{ config('archive.upload_limit_mb') }} MB.
            @if($archive->exists && $archive->currentFile)
                Berkas aktif adalah {{ $archive->currentFile->file_name }}. Unggah penggantinya untuk membuat versi baru.
            @else
                Berkas wajib untuk arsip digital.
            @endif
        </p></div></fieldset>
        <div class="form-actions"><button class="action">Simpan arsip</button><a href="{{ $archive->exists ? route('archives.show', $archive) : route('archives.index') }}">Batal</a></div>
    </form>
</div>
@endsection
