@extends('layout')
@section('title', $archive->title)
@section('content')
<a class="back" href="{{ route('archives.index') }}">← Daftar arsip</a>
<p class="eyebrow">{{ $archive->reference_number }}</p>
<div class="section-heading">
    <h1>{{ $archive->title }}</h1>
    <div class="archive-actions">
    @can('manageAccess', $archive)<a href="{{ route('archives.access', $archive) }}">Kelola izin</a>@endcan
    @can('update', $archive)<a class="action" href="{{ route('archives.edit', $archive) }}">Ubah arsip</a>@endcan
    </div>
</div>
@include('master.feedback')
<nav class="section-links" aria-label="Bagian detail arsip">
    <a href="#metadata">Metadata</a><a href="#berkas">Berkas aktif</a>
    @if($versions->total())<a href="#versi">Riwayat versi</a>@endif
    @can('borrow', $archive)<a href="#pinjam">Peminjaman</a>@endcan
    <a href="#riwayat">Riwayat perubahan</a>
</nav>
<div class="detail-grid">
<section class="card">
    <h2 id="metadata">Metadata arsip</h2>
    <p class="archive-description">{{ $archive->description }}</p>
    <dl class="archive-metadata">
        <div><dt>Tanggal arsip</dt><dd>{{ $archive->archive_date->format('d/m/Y') }}</dd></div>
        <div><dt>Klasifikasi</dt><dd>{{ $archive->classification->code }} · {{ $archive->classification->name }}</dd></div>
        <div><dt>Unit pengolah</dt><dd>{{ $archive->unit->name }}</dd></div>
        <div><dt>Pembuat</dt><dd>{{ $archive->creator->name }}</dd></div>
        <div><dt>Jenis arsip</dt><dd>{{ ucfirst($archive->archive_type) }}</dd></div>
        <div><dt>Kerahasiaan</dt><dd>{{ ucfirst($archive->confidentiality) }}</dd></div>
        <div><dt>Status</dt><dd>{{ ucfirst($archive->status) }}</dd></div>
        <div><dt>Akhir retensi</dt><dd>{{ $archive->retention_end_date?->format('d/m/Y') ?? 'Belum ditetapkan' }}</dd></div>
        @if($archive->archive_type === 'fisik')<div><dt>Lokasi fisik</dt><dd>{{ $archive->physical_location }}</dd></div>@endif
    </dl>
</section>
<section class="card file-panel"><span class="tile-icon"><x-icon name="file" /></span><h2 id="berkas">Berkas aktif</h2>
    @if($file = $archive->currentFile)
        <strong>{{ $file->file_name }}</strong>
        <p>Versi {{ $file->version_no }} · {{ number_format($file->size_bytes, 0, ',', '.') }} byte · {{ $file->mime_type }}</p>
        <p>Diunggah oleh {{ $file->uploader->name }} pada {{ $file->uploaded_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB</p>
        <div class="archive-actions">
            @if($file->canPreview())<a href="{{ route('archives.preview', $archive) }}" target="_blank" rel="noopener">Pratinjau <span class="subtle">(tab baru)</span></a>@endif
            @can('download', $archive)<a class="action" href="{{ route('archives.download', $archive) }}">Unduh berkas</a>@endcan
        </div>
        <details class="file-check"><summary>Lihat checksum SHA-256</summary><code class="checksum">{{ $file->checksum_sha256 }}</code></details>
    @else
        <p>Belum ada berkas digital.</p>
    @endif
</section>
</div>
@if($versions->total())
<h2 id="versi">Riwayat versi berkas</h2>
<div class="card"><table><thead><tr><th>Versi</th><th>Berkas</th><th>Pengunggah</th><th>Waktu (WIB)</th><th>Akses</th></tr></thead><tbody>
@foreach($versions as $version)<tr><td data-label="Versi">{{ $version->version_no }} {{ $version->is_current ? '· Aktif' : '' }}</td><td data-label="Berkas">{{ $version->file_name }}</td><td data-label="Pengunggah">{{ $version->uploader->name }}</td><td data-label="Waktu">{{ $version->uploaded_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }}</td><td data-label="Akses">@can('download',$archive)<a href="{{ route('archives.version.download',[$archive,$version->version_no]) }}">Unduh versi {{ $version->version_no }}</a>@else Lihat metadata @endcan</td></tr>@endforeach
</tbody></table>@include('archives.pager',['pages'=>$versions])</div>
@endif
@can('borrow',$archive)
<h2 id="pinjam">Pinjam arsip fisik</h2><div class="card">@if($archive->hasOpenLoan())Arsip sedang dalam proses peminjaman.@else
<form method="post" action="{{ route('loans.store',$archive) }}">@csrf
<label for="purpose">Tujuan peminjaman</label><textarea id="purpose" name="purpose" required maxlength="2000">{{ is_string(old('purpose')) ? old('purpose') : '' }}</textarea>
<x-field type="date" name="due_date" label="Tanggal harus kembali" required />
<div class="form-actions"><button class="action">Ajukan peminjaman</button></div></form>@endif</div>
@endcan
<h2 id="riwayat">Riwayat perubahan</h2>
<div class="card">
    <ol class="history">
        @forelse($history as $event)
            <li><strong>{{ ['create' => 'Arsip dibuat', 'update' => 'Arsip diperbarui', 'delete' => 'Arsip dihapus','loan'=>'Peminjaman','disposition'=>'Keputusan penyusutan','retention'=>'Peralihan retensi'][$event->action] }}</strong>
                @if(isset($event->metadata['version_no'])) · Versi {{ $event->metadata['version_no'] }} @endif
                @if(isset($event->metadata['decision']) || isset($event->metadata['status']))
                    · {{ ucfirst(str_replace('_',' ',$event->metadata['decision'] ?? $event->metadata['status'])) }}
                @endif
                <small>{{ $event->user?->name ?? 'Sistem' }} · {{ $event->created_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB</small>
            </li>
        @empty
            <li>Belum ada perubahan tercatat.</li>
        @endforelse
    </ol>
    @include('archives.pager', ['pages' => $history])
</div>
@can('delete', $archive)
    <details class="delete-panel"><summary>Hapus arsip</summary>
        <p>Hapus arsip ini dari daftar instansi? Berkas dan riwayatnya tetap tersimpan.</p>
        <form method="post" action="{{ route('archives.destroy', $archive) }}">@csrf @method('DELETE')<button class="danger">Ya, hapus arsip</button></form>
    </details>
@endcan
@endsection
