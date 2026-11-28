@extends('layout')
@section('title', 'Log audit')
@section('content')
<div class="section-heading"><div><h1>Log audit</h1><p class="subtle">{{ number_format($events->total(), 0, ',', '.') }} aktivitas tercatat.</p></div></div>
<div class="card"><table>
    <thead><tr><th>Waktu (WIB)</th><th>Pengguna</th><th>Aktivitas</th><th>Objek dan rincian</th><th>Alamat IP</th></tr></thead>
    <tbody>
    @forelse($events as $event)
        <tr>
            <td data-label="Waktu (WIB)">{{ $event->created_at->timezone('Asia/Jakarta')->format('d/m/Y H:i:s') }}</td>
            <td data-label="Pengguna">{{ $event->user?->name ?? 'Sistem' }}</td>
            <td data-label="Aktivitas">{{ Lang::has('audit.actions.'.$event->action) ? __('audit.actions.'.$event->action) : $event->action }}</td>
            <td data-label="Objek dan rincian"><div>
                @if($event->archive_id)
                    @if($event->archive && !$event->archive->trashed())
                        <a href="{{ route('archives.show', $event->archive) }}">{{ $event->archive->reference_number }}</a>
                    @else
                        {{ $event->archive?->reference_number ?? 'Arsip #'.$event->archive_id }}
                    @endif
                @elseif(isset($event->metadata['table']))
                    {{ __('audit.tables.'.$event->metadata['table']) }} #{{ $event->metadata['id'] ?? '—' }}
                @else
                    Akun instansi
                @endif
                @if($event->action === 'view' && isset($event->metadata['source']))
                    <small> · {{ __('audit.sources.'.$event->metadata['source']) }}</small>
                @endif
                @if(isset($event->metadata['previous_confidentiality'], $event->metadata['confidentiality']))
                    <small class="audit-note">Kerahasiaan · {{ ucfirst($event->metadata['previous_confidentiality']) }} → {{ ucfirst($event->metadata['confidentiality']) }}</small>
                @endif
                @if(isset($event->metadata['version_no']))<small> · Versi {{ $event->metadata['version_no'] }}</small>@endif
                @if($event->action === 'permission_change')
                    <small class="audit-note">{{ isset($event->metadata['user_id']) ? 'Pengguna #'.$event->metadata['user_id'] : 'Unit #'.($event->metadata['unit_id'] ?? '—') }}
                        · {{ collect($event->metadata['previous'] ?? [])->map(fn ($level) => __('audit.permissions.'.$level))->join(', ') ?: 'Tanpa izin khusus' }}
                        → {{ isset($event->metadata['permission']) ? __('audit.permissions.'.$event->metadata['permission']) : 'Dicabut' }}</small>
                @endif
                @if($event->archive && in_array($event->action,['disposition','retention','loan'],true))
                    <small class="audit-note">{{ ucfirst(str_replace('_',' ',$event->metadata['decision'] ?? $event->metadata['status'] ?? '')) }} · {{ $event->metadata['notes'] ?? '' }} {{ $event->metadata['next_review_on'] ?? '' }}</small>
                @endif
                @if(isset($event->metadata['previous_access'], $event->metadata['current_access']))
                    @foreach(['role_id' => 'Peran', 'unit_id' => 'Unit', 'is_active' => 'Status aktif'] as $field => $label)
                        @if($event->metadata['previous_access'][$field] != $event->metadata['current_access'][$field])
                            <small class="audit-note">{{ $label }} · {{ $field === 'is_active' ? ($event->metadata['previous_access'][$field] ? 'Ya' : 'Tidak') : '#'.$event->metadata['previous_access'][$field] }}
                                → {{ $field === 'is_active' ? ($event->metadata['current_access'][$field] ? 'Ya' : 'Tidak') : '#'.$event->metadata['current_access'][$field] }}</small>
                        @endif
                    @endforeach
                @endif
            </div></td>
            <td data-label="Alamat IP">{{ $event->ip_address ?? '—' }}</td>
        </tr>
    @empty<tr><td colspan="5">Belum ada aktivitas tercatat.</td></tr>@endforelse
    </tbody>
</table>@include('archives.pager', ['pages' => $events])</div>
@endsection
