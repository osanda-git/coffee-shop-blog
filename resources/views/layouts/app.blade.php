<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name').' journal')</title>
    <meta name="description" content="@yield('description', 'Notes from our roastery and bar on how we buy, roast, and brew.')">
    <script>document.documentElement.classList.add('js')</script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,400..800&family=Newsreader:ital,opsz,wght@0,6..72,400..600;1,6..72,400..600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/site.css') }}">
</head>
<body data-stage="@yield('stage', 'green')">
    <div class="roast-bar" aria-hidden="true"><span></span></div>
    <div class="bg-bean" aria-hidden="true">@include('partials.bean')</div>

    <header class="nav">
        <a class="nav__brand" href="{{ route('home') }}">{{ config('app.name') }}</a>
        <nav class="nav__links" aria-label="Main">
            <a href="{{ route('blog.index') }}">Journal</a>
            <a href="{{ route('home') }}#visit">Visit</a>
        </nav>
    </header>

    <main>@yield('content')</main>

    <footer class="footer">
        <div class="wrap">&copy; {{ date('Y') }} {{ config('app.name') }}</div>
    </footer>

    <div class="readout" aria-hidden="true">
        <b data-temp>22&deg;C</b> <span data-stage-name>Green beans</span>
    </div>

    <script src="{{ asset('js/site.js') }}" defer></script>
</body>
</html>
