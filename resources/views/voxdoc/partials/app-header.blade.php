@php($u = auth()->user())
<header class="app-header">
    <div class="wrap">
        <a class="brand" href="{{ route('orders.index') }}">
            <span class="brand-mark">@include('voxdoc.partials.icon', ['n' => 'logo', 's' => 22])</span>
            <span>VoxDoc</span>
        </a>
        <nav class="app-nav" aria-label="Application">
            <a href="{{ route('orders.index') }}" @if(request()->routeIs('orders.index','orders.show')) aria-current="page" @endif>Mes commandes</a>
            <a href="{{ route('orders.create') }}" @if(request()->routeIs('orders.create')) aria-current="page" @endif>Nouvelle commande</a>
            <a href="{{ route('pricing') }}">Tarifs</a>
            @if ($u->is_admin)<a href="{{ route('admin.index') }}" @if(request()->routeIs('admin.*')) aria-current="page" @endif>Admin</a>@endif
        </nav>
        <div class="pills">
            <span class="pill" title="Minutes de transcription restantes"><b>{{ $u->stt_minutes }}</b> min</span>
            @if (config('voxdoc.features.voice'))
                <span class="pill pill-voice" title="Minutes de voix restantes"><b>{{ $u->voice_minutes }}</b> min voix</span>
            @endif
            <div class="usermenu">
                <button class="usermenu-btn" type="button" aria-expanded="false" aria-haspopup="true">
                    <span class="avatar">{{ mb_strtoupper(mb_substr($u->name, 0, 1)) }}</span>
                    <span class="sr-only">Mon compte</span>
                </button>
                <div class="usermenu-panel">
                    <a href="{{ route('orders.create') }}">Nouvelle commande</a>
                    <a href="{{ route('pricing') }}">Tarifs</a>
                    @if (Route::has('profile.edit'))<a href="{{ route('profile.edit') }}">Mon profil</a>@endif
                    <form method="post" action="{{ route('logout') }}">@csrf<button type="submit">Se déconnecter</button></form>
                </div>
            </div>
        </div>
    </div>
</header>
