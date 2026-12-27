<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#080808">
    <meta name="description" content="XBUFF Entertainment connects culture, creativity and unforgettable experiences across borders.">
    <title>@yield('title', 'XBUFF Entertainment - Culture Beyond Entertainment')</title>
    <link rel="stylesheet" href="{{ asset('css/site.css') }}?v=20261227-6">
</head>
<body>
    <a class="skip-link" href="#main">Skip to content</a>
    <header class="site-header">
        <a class="wordmark" href="{{ route('home') }}" aria-label="XBUFF Entertainment home">
            <img class="brand-logo" src="{{ asset('images/xbuff-entertainment-header-logo.png') }}" alt="XBUFF Entertainment">
        </a>
        <nav class="primary-nav" aria-label="Main navigation">
            <a href="{{ route('about') }}">About</a>
            <a href="{{ route('music-talent') }}">Music &amp; talent</a>
            <a href="{{ route('events-lifestyle') }}">Events &amp; lifestyle</a>
            <a href="{{ route('portfolio') }}">Portfolio</a>
        </nav>
        <a class="header-cta" href="{{ route('contact') }}">Start a conversation <span aria-hidden="true"><svg class="arrow-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 19 19 5M8 5h11v11"/></svg></span></a>
        <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="mobile-navigation" aria-label="Open navigation">
            <span></span><span></span>
        </button>
    </header>

    <nav class="mobile-nav" id="mobile-navigation" aria-label="Mobile navigation" hidden>
        <a href="{{ route('about') }}">About</a>
        <a href="{{ route('music-talent') }}">Music &amp; talent</a>
        <a href="{{ route('events-lifestyle') }}">Events &amp; lifestyle</a>
        <a href="{{ route('portfolio') }}">Portfolio</a>
        <a href="{{ route('contact') }}">Contact</a>
    </nav>

    <main id="main">
        @yield('content')
    </main>

    <footer class="site-footer">
        <a class="wordmark wordmark--footer" href="{{ route('home') }}" aria-label="XBUFF Entertainment home">
            <img class="brand-logo" src="{{ asset('images/xbuff-entertainment-header-logo.png') }}" alt="XBUFF Entertainment">
        </a>
        <p>Culture Beyond Entertainment<span class="trademark">™</span></p>
        <span class="footer-meta">Lagos · Doha <span>© {{ date('Y') }} XBUFF Entertainment</span></span>
    </footer>
    <script src="{{ asset('js/site.js') }}" defer></script>
</body>
</html>
