<nav class="side-links" aria-label="Navigasi utama">
    <a href="{{ route('dashboard') }}" @if(request()->routeIs('dashboard')) aria-current="page" @endif><x-icon name="dashboard" /> Beranda</a>
    @can('viewAny', App\Models\Archive::class)
        <a href="{{ route('archives.index') }}" @if(request()->routeIs('archives.*')) aria-current="location" @endif><x-icon name="folder" /> Daftar arsip</a>
    @endcan
    <div class="nav-rule"></div>
    @foreach(config('archive.sections') as $key => $section)
        @can($key)
            <a href="{{ route($key) }}" @if(request()->routeIs($key, $key.'.*')) aria-current="location" @endif><x-icon :name="$key" /> {{ $section['label'] }}</a>
        @endcan
    @endforeach
</nav>
<div class="side-footer">
    <div class="identity"><span class="avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
        <div><strong>{{ auth()->user()->name }}</strong><small>{{ auth()->user()->role->label }}</small></div>
    </div>
    <form action="{{ route('logout') }}" method="post">@csrf<button class="signout"><x-icon name="logout" /> Keluar</button></form>
</div>
