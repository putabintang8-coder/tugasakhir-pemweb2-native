<ul class="tree">
    @foreach($nodes as $node)
        <li>
            <div class="tree-row">
                <div><strong>{{ $node->code }}</strong> · {{ $node->name }}
                    <small>Retensi · {{ $node->retentionSchedule?->name ?? 'Belum ditetapkan' }}</small>
                </div>
                <a href="{{ route('classification.edit', $node) }}" aria-label="Ubah {{ $node->name }}">Ubah</a>
            </div>
            @if($branches->has($node->id))
                @include('master.lists.branch', ['nodes' => $branches->get($node->id)])
            @endif
        </li>
    @endforeach
</ul>
