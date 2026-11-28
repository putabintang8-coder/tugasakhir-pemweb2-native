@extends('layout')
@section('title', 'Daftar arsip')
@section('content')
<div class="section-heading">
    <div><h1>Daftar arsip</h1><p class="subtle">{{ $archives->total() }} {{ $filters ? 'arsip sesuai pencarian.' : 'arsip dapat Anda akses.' }}</p></div>
    @can('create', App\Models\Archive::class)
        <a class="action" href="{{ route('archives.create') }}"><x-icon name="plus" /> Tambah arsip</a>
    @endcan
</div>
@include('master.feedback')
@include('archives.search')
<div class="card">
    @if($archives->isEmpty())
        <div class="empty"><span class="tile-icon"><x-icon name="folder" /></span><p>{{ $filters ? 'Tidak ada arsip yang sesuai. Ubah kata kunci atau filter.' : 'Belum ada arsip yang dapat ditampilkan.' }}</p></div>
    @else
        <table class="archive-list">
            <thead><tr><th>Judul dan nomor arsip</th><th>Tanggal</th><th>Klasifikasi</th><th>Unit kerja</th><th>Kerahasiaan</th><th>Status</th></tr></thead>
            <tbody>
            @foreach($archives as $archive)
                <tr>
                    <td class="archive-identity" data-label="Judul dan nomor arsip"><a href="{{ route('archives.show', $archive) }}"><span class="tile-icon"><x-icon :name="$archive->archive_type === 'fisik' ? 'folder' : 'file'" /></span><span>{{ $archive->title }}<small>{{ $archive->reference_number }}</small></span></a></td>
                    <td data-label="Tanggal">{{ $archive->archive_date->format('d/m/Y') }}</td>
                    <td data-label="Klasifikasi">{{ $archive->classification->name }}</td><td data-label="Unit kerja">{{ $archive->unit->name }}</td>
                    <td data-label="Kerahasiaan"><span class="badge {{ $archive->confidentiality }}">{{ ucfirst($archive->confidentiality) }}</span></td><td data-label="Status"><span class="badge {{ $archive->status }}">{{ ucfirst($archive->status) }}</span></td>
                </tr>
            @endforeach
            </tbody>
        </table>
    @endif
    @include('archives.pager', ['pages' => $archives])
</div>
@endsection
