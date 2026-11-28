@extends('layout')
@section('title','Laporan')
@section('content')
<div class="section-heading"><h1>Laporan arsip</h1><div class="archive-actions">
<a class="action" href="{{ route('reports.export','xlsx') }}">Unduh Excel</a>
<a class="action" href="{{ route('reports.export','pdf') }}">Unduh PDF</a></div></div>
<p>Jumlah arsip sesuai hak akses Anda pada {{ now('Asia/Jakarta')->format('d/m/Y') }}.</p>
<div class="card"><table><thead><tr>@foreach($rows[0] as $label)<th>{{ $label }}</th>@endforeach</tr></thead>
<tbody>@foreach(array_slice($rows,1) as $row)<tr>@foreach($row as $i => $value)<td data-label="{{ $rows[0][$i] }}">{{ $value }}</td>@endforeach</tr>@endforeach</tbody></table></div>
@endsection
