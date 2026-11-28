<form class="card archive-search" action="{{ route('archives.index') }}" method="get">
    <div class="search-row">
        <x-field type="search" name="q" label="Cari arsip" placeholder="Judul, deskripsi, atau nomor arsip" :value="$filters['q'] ?? ''" maxlength="160" />
        <button class="action">Cari</button>
    </div>
    <details @if($errors->any()) open @endif>
        <summary>Filter arsip</summary>
        <div class="search-filters">
            <x-select-field name="classification_id" label="Klasifikasi" placeholder="Semua klasifikasi" :value="$filters['classification_id'] ?? null"
                :options="$classifications->mapWithKeys(fn ($item) => [$item->id => $item->code.' · '.$item->name])" />
            <x-select-field name="unit_id" label="Unit kerja" placeholder="Semua unit" :value="$filters['unit_id'] ?? null" :options="$units" />
            <x-select-field name="confidentiality" label="Kerahasiaan" placeholder="Semua tingkat" :value="$filters['confidentiality'] ?? null" :options="['publik'=>'Publik','internal'=>'Internal','rahasia'=>'Rahasia']" />
            <x-select-field name="status" label="Status arsip" placeholder="Semua status" :value="$filters['status'] ?? null" :options="['draft'=>'Draft','aktif'=>'Aktif','inaktif'=>'Inaktif','musnah'=>'Musnah','permanen'=>'Permanen']" />
            <x-field type="date" name="date_from" label="Tanggal arsip mulai" :value="$filters['date_from'] ?? ''" />
            <x-field type="date" name="date_to" label="Tanggal arsip sampai" :value="$filters['date_to'] ?? ''" />
            <x-select-field name="tag_id" label="Tag" placeholder="Semua tag" :value="$filters['tag_id'] ?? null" :options="$tags" />
        </div>
        <button class="action">Terapkan filter</button>
    </details>
</form>
@if($filters)
    @php
        $names = ['q'=>'Kata kunci', 'classification_id'=>'Klasifikasi', 'unit_id'=>'Unit', 'tag_id'=>'Tag', 'confidentiality'=>'Kerahasiaan', 'status'=>'Status', 'date_from'=>'Mulai', 'date_to'=>'Sampai'];
    @endphp
    <nav class="filter-chips" aria-label="Filter aktif">
        @foreach($filters as $key => $value)
            @php
                $display = match ($key) {
                    'classification_id' => $classifications->find($value)?->name,
                    'unit_id' => $units->get($value),
                    'tag_id' => $tags->get($value),
                    default => $value,
                };
                $label = $names[$key].' · '.($display ?? $value);
            @endphp
            <a href="{{ route('archives.index', collect($filters)->except($key)->all()) }}" aria-label="Hapus filter {{ $label }}">{{ $label }} <span aria-hidden="true">×</span></a>
        @endforeach
        <a class="reset-filters" href="{{ route('archives.index') }}">Atur ulang</a>
    </nav>
@endif
