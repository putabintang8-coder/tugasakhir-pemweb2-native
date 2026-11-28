@extends('layout')
@section('title', 'Beranda')
@section('content')
<div class="section-heading"><div><h1>Beranda</h1><p class="subtle">Selamat datang, {{ auth()->user()->name }}.</p></div>
    @can('create', App\Models\Archive::class)<a class="action" href="{{ route('archives.create') }}"><x-icon name="plus" /> Tambah arsip</a>@endcan
</div>
<section class="collection">
    <div class="collection-copy"><h2>Koleksi arsip</h2>
        <p>{{ number_format($archiveCount, 0, ',', '.') }} arsip dapat Anda akses. {{ $typeCounts['digital'] ?? 0 }} digital · {{ $typeCounts['fisik'] ?? 0 }} fisik.</p>
        <a class="light-action" href="{{ route('archives.index') }}">Buka daftar arsip <x-icon name="arrow" /></a>
    </div>
</section>
@if($reviewCount)<p class="notice"><a href="{{ route('disposition') }}">{{ $reviewCount }} arsip menunggu peninjauan retensi.</a></p>@endif
<div class="dashboard-grid">
    <section class="card recent"><div class="panel-head"><h2>Arsip terbaru</h2></div>
        @forelse($recent as $record)
            <a class="record-row" href="{{ route('archives.show', $record) }}"><span class="tile-icon"><x-icon name="file" /></span>
                <span class="record-text"><strong>{{ $record->title }}</strong><small>{{ $record->reference_number }} · {{ $record->unit->name }}</small></span>
                <x-icon name="arrow" />
            </a>
        @empty
            <div class="empty"><span class="tile-icon"><x-icon name="folder" /></span><p>Belum ada arsip yang dapat ditampilkan.</p></div>
        @endforelse
    </section>
    <section class="card shortcuts"><div class="panel-head"><h2>Ruang kerja</h2></div>
        @foreach(config('archive.sections') as $key => $section)
            @can($key)<a href="{{ route($key) }}"><x-icon :name="$key" />{{ $section['label'] }}<x-icon name="arrow" /></a>@endcan
        @endforeach
    </section>
</div>
@endsection
