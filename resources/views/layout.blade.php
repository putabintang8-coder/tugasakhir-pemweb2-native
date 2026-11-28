<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#202c5e">
    <title>@yield('title') · Web Arsip Digital</title>
    <link rel="stylesheet" href="{{ asset('arsip.css') }}">
    <script defer src="{{ asset('arsip.js') }}"></script>
</head>
<body class="{{ auth()->check() ? 'workspace' : 'guest' }}">
<a class="skip" href="#content">Lewati ke konten</a>
@auth
    <aside class="sidebar">
        <a class="brand" href="{{ route('dashboard') }}"><span class="mark" aria-hidden="true"></span>Arsip Digital</a>
        @include('partials.navigation')
    </aside>
    <div class="work-area">
        <header class="context-bar">
            <a class="brand mobile-brand" href="{{ route('dashboard') }}"><span class="mark" aria-hidden="true"></span>Arsip Digital</a>
            <span class="unit-context"><x-icon name="organization" /> {{ auth()->user()->unit->name }}</span>
            <time datetime="{{ now('Asia/Jakarta')->toDateString() }}">{{ now('Asia/Jakarta')->locale('id')->translatedFormat('l, j F Y') }}</time>
            <details class="mobile-menu"><summary aria-label="Menu navigasi"><x-icon name="menu" /> Menu</summary>
                <div class="mobile-panel">@include('partials.navigation')</div>
            </details>
        </header>
        <main id="content" class="work-content">@yield('content')</main>
    </div>
@else
    <main id="content" class="guest-shell">
        <div class="auth-art">
            <div class="poster-brand"><span class="mark" aria-hidden="true"></span><span>Web Arsip<br><i>Digital.</i></span></div>
        </div>
        <div class="guest-panel">@yield('content')</div>
    </main>
@endauth
</body>
</html>
