<table>
    <thead><tr><th>Kode</th><th>Nama unit</th><th>Unit induk</th><th>Tindakan</th></tr></thead>
    <tbody>
    @forelse($items as $item)
        <tr>
            <td data-label="Kode">{{ $item->code }}</td>
            <td data-label="Nama unit">{{ $item->name }}</td>
            <td data-label="Unit induk">{{ $item->parent?->name ?? 'Unit teratas' }}</td>
            <td data-label="Tindakan"><a href="{{ route($section.'.edit', $item) }}" aria-label="Ubah {{ $item->name }}">Ubah</a></td>
        </tr>
    @empty
        <tr><td colspan="4">Belum ada unit kerja.</td></tr>
    @endforelse
    </tbody>
</table>
