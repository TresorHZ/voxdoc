<header class="site-header">
    <div class="wrap">
        <a class="brand" href="{{ route('home') }}" aria-label="VoxDoc Africa, accueil">
            <span class="brand-mark">@include('voxdoc.partials.icon', ['n' => 'logo', 's' => 22])</span>
            <span>VoxDoc <small>Africa</small></span>
        </a>
        <nav class="nav" aria-label="Navigation principale">
            <a href="{{ route('home') }}#fonctionnement">Fonctionnement</a>
            <a href="{{ route('home') }}#usages">Pour qui</a>
            <a href="{{ route('pricing') }}">Tarifs</a>
            <a href="{{ route('tips.index') }}">Conseils</a>
            <a href="{{ route('home') }}#questions">Questions</a>
        </nav>
        <div class="header-cta">
            @auth
                <a class="btn btn-gold btn-sm" href="{{ route('orders.index') }}">Mes commandes</a>
            @else
                <a class="link-quiet" href="{{ route('login') }}" style="color:#fff">Connexion</a>
                <a class="btn btn-gold btn-sm" href="{{ route('register') }}">Essayer gratuitement</a>
            @endauth
            <button class="menu-toggle" type="button" aria-label="Menu" aria-expanded="false"><span></span><span></span><span></span></button>
        </div>
    </div>
</header>
