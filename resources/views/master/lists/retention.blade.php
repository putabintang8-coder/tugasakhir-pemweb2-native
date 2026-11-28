<table>
    <thead><tr><th>Nama jadwal</th><th>Aktif (tahun)</th><th>Inaktif (tahun)</th><th>Nasib akhir</th><th>Tindakan</th></tr></thead>
    <tbody>
    @forelse($items as $item)
        <tr>
            <td data-label="Nama jadwal">{{ $item->name }}</td>
            <td data-label="Aktif (tahun)">{{ $item->active_years }}</td>
            <td data-label="Inaktif (tahun)">{{ $item->inactive_years }}</td>
            <td data-label="Nasib akhir">{{ config('archive.dispositions')[$item->final_disposition] }}</td>
            <td data-label="Tindakan"><a href="{{ route($section.'.edit', $item) }}" aria-label="Ubah {{ $item->name }}">Ubah</a></td>
        </tr>
    @empty
        <tr><td colspan="5">Belum ada jadwal retensi.</td></tr>
    @endforelse
    </tbody>
</table>
