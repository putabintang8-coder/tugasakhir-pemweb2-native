@extends('layout')
@section('title','Penyusutan')
@section('content')
<h1>Penyusutan</h1><p>{{ $items->total() }} arsip telah mencapai tanggal peninjauan.</p>
@include('master.feedback')
@forelse($items as $archive)
<section class="card"><h2><a href="{{ route('archives.show',$archive) }}">{{ $archive->title }}</a></h2>
<p>{{ $archive->reference_number }} · Akhir retensi {{ $archive->retention_end_date?->format('d/m/Y') }} · Usulan jadwal {{ config('archive.dispositions')[$archive->classification->retentionSchedule?->final_disposition] ?? 'Belum ditetapkan' }}</p>
<details><summary>Tinjau dan putuskan</summary><form method="post" action="{{ route('disposition.store',$archive) }}">@csrf
<label>Keputusan<select name="decision" required><option value="">Pilih keputusan</option>@foreach(config('archive.dispositions') as $key=>$label)<option value="{{ $key }}">{{ $label }}</option>@endforeach</select></label>
<label>Alasan keputusan<textarea name="notes" required maxlength="2000"></textarea></label>
<label>Tanggal tinjau berikutnya (untuk dinilai kembali)<input type="date" name="next_review_on"></label>
<button class="action">Tetapkan keputusan</button></form></details></section>
@empty<div class="card">Belum ada arsip yang perlu ditinjau.</div>@endforelse
@include('archives.pager',['pages'=>$items])
@endsection
