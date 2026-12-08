@php($shell = trim($__env->yieldContent('shell', 'site')))
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'VoxDoc Africa')</title>
    <meta name="description" content="@yield('description', 'Transformez vos cours, réunions et vocaux WhatsApp en textes clairs : transcription, résumé et points à retenir.')">
    <meta name="theme-color" content="#0f1636">
    <meta name="robots" content="{{ $shell === 'app' ? 'noindex,nofollow' : trim($__env->yieldContent('robots', 'index,follow')) }}">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="VoxDoc Africa">
    <meta property="og:locale" content="fr_FR">
    <meta property="og:title" content="@yield('title', 'VoxDoc Africa')">
    <meta property="og:description" content="@yield('description', 'Transformez vos cours, réunions et vocaux WhatsApp en textes clairs : transcription, résumé et points à retenir.')">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset('og-image.png') }}">
    <meta name="twitter:card" content="summary_large_image">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="48x48">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,700;12..96,800&family=Figtree:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/voxdoc.css') }}">
    @yield('head')
</head>
<body>
@if ($shell === 'app')
    @include('voxdoc.partials.app-header')
@else
    @include('voxdoc.partials.site-header')
@endif

<main>
    @if (session('ok'))<div class="wrap" style="padding-top:1rem"><div class="msg msg-ok">{{ session('ok') }}</div></div>@endif
    @yield('content')
</main>

@if ($shell !== 'app')
    <footer class="site-footer">
        <div class="wrap">
            <div>
                <strong style="font-family:var(--f-display);color:#fff">VoxDoc Africa</strong><br>
                Fait au Bénin, pour les francophones d'Afrique.
            </div>
            <nav class="footer-links" aria-label="Pied de page">
                <a href="{{ route('home') }}#fonctionnement">Fonctionnement</a>
                <a href="{{ route('pricing') }}">Tarifs</a>
                <a href="{{ route('home') }}#questions">Questions</a>
                <a href="{{ route('tips.index') }}">Conseils</a>
                <a href="{{ route('terms') }}">Conditions</a>
                <a href="{{ route('privacy') }}">Confidentialité</a>
            </nav>
        </div>
    </footer>
@endif
<div id="toast" class="toast" role="status" aria-live="polite"></div>
<script src="{{ asset('js/voxdoc.js') }}" defer></script>
</body>
</html>
