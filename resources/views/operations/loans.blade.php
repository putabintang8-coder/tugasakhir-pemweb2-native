@extends('layout')
@section('title','Peminjaman')
@section('content')
<h1>Peminjaman arsip fisik</h1>
@include('master.feedback')
<div class="card"><table><thead><tr><th>Arsip dan tujuan</th><th>Peminjam</th><th>Jatuh tempo</th><th>Status</th><th>Pengelolaan</th></tr></thead><tbody>
@forelse($loans as $loan)<tr>
<td data-label="Arsip dan tujuan"><div>@if($loan->archive)<a href="{{ route('archives.show',$loan->archive) }}">{{ $loan->archive->title }}</a>@else Arsip #{{ $loan->archive_id }} @endif<br>{{ $loan->purpose }}</div></td>
<td data-label="Peminjam">{{ $loan->borrower->name }}</td><td data-label="Jatuh tempo">{{ $loan->due_date->format('d/m/Y') }}</td>
<td data-label="Status"><div><span class="badge {{ $loan->status }}">{{ ucfirst($loan->status) }}</span> @if($loan->returned_at)<small>{{ $loan->returned_at->timezone('Asia/Jakarta')->format('d/m/Y') }}</small>@endif</div></td>
<td data-label="Pengelolaan"><div>{{ $loan->approver?->name ?? 'Menunggu pemeriksaan' }}
@can('processLoans')<div class="loan-actions">@foreach(App\Models\Loan::TRANSITIONS[$loan->status] ?? [] as $next)
<form method="post" action="{{ route('loans.transition',$loan) }}">@csrf @method('PATCH')
<button name="status" value="{{ $next }}" class="loan-step {{ $next === 'ditolak' ? 'decline' : '' }}">{{ ['disetujui'=>'Setujui','ditolak'=>'Tolak','dipinjam'=>'Catat penyerahan','dikembalikan'=>'Catat pengembalian'][$next] }}</button></form>
@endforeach</div>@endcan</div></td></tr>
@empty<tr><td colspan="5">Belum ada peminjaman. Pengajuan tersedia di halaman detail arsip fisik.</td></tr>@endforelse
</tbody></table>@include('archives.pager',['pages'=>$loans])</div>
@endsection
