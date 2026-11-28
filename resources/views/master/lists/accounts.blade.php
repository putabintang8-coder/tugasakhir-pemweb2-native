<table>
    <thead><tr><th>Nama pengguna</th><th>Email</th><th>Peran</th><th>Unit kerja</th><th>Status</th><th>Tindakan</th></tr></thead>
    <tbody>
    @forelse($items as $item)
        <tr>
            <td data-label="Nama pengguna">{{ $item->name }}</td>
            <td data-label="Email">{{ $item->email }}</td>
            <td data-label="Peran">{{ $item->role->label }}</td>
            <td data-label="Unit kerja">{{ $item->unit->name }}</td>
            <td data-label="Status">{{ $item->is_active ? 'Aktif' : 'Nonaktif' }}</td>
            <td data-label="Tindakan"><a href="{{ route($section.'.edit', $item) }}" aria-label="Ubah {{ $item->name }}">Ubah</a></td>
        </tr>
    @empty
        <tr><td colspan="6">Belum ada pengguna.</td></tr>
    @endforelse
    </tbody>
</table>
@if($items->hasPages())
    <nav class="pager" aria-label="Halaman pengguna">
        @if($items->previousPageUrl())<a href="{{ $items->previousPageUrl() }}">← Sebelumnya</a>@endif
        <span>Halaman {{ $items->currentPage() }} dari {{ $items->lastPage() }}</span>
        @if($items->nextPageUrl())<a href="{{ $items->nextPageUrl() }}">Berikutnya →</a>@endif
    </nav>
@endif
