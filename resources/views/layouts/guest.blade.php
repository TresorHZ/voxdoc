<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>VoxDoc Africa</title>
    <meta name="robots" content="noindex,follow">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="48x48">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,700;12..96,800&family=Figtree:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/voxdoc.css') }}">
</head>
<body>
<div class="auth">
    <aside class="auth-side">
        <a class="brand" href="{{ url('/') }}" style="color:#fff">
            <span class="brand-mark">@include('voxdoc.partials.icon', ['n' => 'logo', 's' => 22])</span><span>VoxDoc <small>Africa</small></span>
        </a>
        <div>
            <h1>Parlez, nous écrivons.</h1>
            <p>{{ \App\Support\Plans::get('decouverte')['stt_minutes'] }} minutes offertes à l'inscription pour essayer avec un vrai enregistrement.</p>
        </div>
        <div class="pagne" role="presentation" style="margin-inline:calc(-1 * clamp(2rem,5vw,4rem));margin-bottom:calc(-1 * clamp(2rem,5vw,4rem))"></div>
    </aside>
    <div class="auth-main">
        <div class="auth-card">
            <a class="brand auth-mobile-brand" href="{{ url('/') }}"><span class="brand-mark">@include('voxdoc.partials.icon', ['n' => 'logo', 's' => 22])</span><span>VoxDoc</span></a>
            {{ $slot }}
        </div>
        <p class="order-meta" style="margin-top:1rem;max-width:440px;text-align:center">En continuant, vous acceptez les <a href="{{ route('terms') }}">conditions d'utilisation</a> et la <a href="{{ route('privacy') }}">politique de confidentialité</a>.</p>
    </div>
</div>
</body>
</html>
