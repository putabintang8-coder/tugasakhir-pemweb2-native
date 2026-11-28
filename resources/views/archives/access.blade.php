@extends('layout')
@section('title', 'Izin akses arsip')
@section('content')
<a class="back" href="{{ route('archives.show', $archive) }}">← Detail arsip</a>
<div class="section-heading"><div><h1>Izin akses arsip</h1><p class="subtle">{{ $archive->reference_number }} · {{ $archive->title }}</p></div></div>
@include('master.feedback')
<div class="card editor">
    <form method="post" action="{{ route('archives.access.store', $archive) }}">
        @csrf
        <h2>Tetapkan izin</h2>
        <p>Pilih satu pengguna atau satu unit. Menyimpan izin baru untuk penerima yang sama akan mengganti izin sebelumnya.</p>
        <div class="field-grid">
            <x-select-field name="user_id" label="Pengguna" placeholder="Pilih pengguna" :options="$users->mapWithKeys(fn ($user) => [$user->id => $user->name.' · '.$user->email])" />
            <x-select-field name="unit_id" label="Unit kerja" placeholder="Pilih unit" :options="$units" />
        </div>
        <x-select-field name="permission" label="Tingkat izin" value="view" :options="['view'=>'Lihat dan pratinjau','download'=>'Lihat dan unduh','edit'=>'Lihat, unduh, dan sunting sesuai peran']" required />
        <div class="form-actions"><button class="action">Simpan izin</button></div>
    </form>
</div>
<h2>Penerima izin khusus</h2>
<div class="card"><table>
    <thead><tr><th>Penerima</th><th>Izin</th><th>Tindakan</th></tr></thead>
    <tbody>@forelse($grants as $grant)
        <tr><td data-label="Penerima">{{ $grant->user ? $grant->user->name.' · '.$grant->user->email : 'Unit '.$grant->unit->name }}</td>
            <td data-label="Izin">{{ ['view'=>'Lihat','download'=>'Unduh','edit'=>'Sunting'][$grant->permission] }}</td>
            <td data-label="Tindakan"><form method="post" action="{{ route('archives.access.destroy', [$archive, $grant]) }}">@csrf @method('DELETE')<button class="revoke">Cabut izin</button></form></td>
        </tr>
    @empty<tr><td colspan="3">Belum ada penerima izin khusus.</td></tr>@endforelse</tbody>
</table></div>
@endsection
