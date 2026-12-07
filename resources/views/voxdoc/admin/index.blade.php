@extends('voxdoc.layout')
@section('shell', 'app')
@section('title', 'Admin - VoxDoc Africa')
@section('content')
<div class="wrap page">
    <div class="page-head"><div><h1>Administration</h1><p>Les 7 derniers jours.</p></div>
        <a class="btn btn-ghost" href="{{ route('admin.users') }}">Utilisateurs</a></div>

    <div class="plans" style="grid-template-columns:repeat(auto-fit,minmax(170px,1fr));margin-bottom:2rem">
        @foreach ([['Inscrits', $stats['users'] . ' (+' . $stats['users_week'] . ')'], ['Commandes', $stats['orders_week']], ['Minutes traitées', $stats['minutes_week']], ['Échecs', $stats['failed_week']], ['Encaissé au total', number_format($stats['revenue'], 0, ',', "\u{202F}") . ' F']] as $c)
            <div class="plan" style="gap:.3rem"><span class="order-meta">{{ $c[0] }}</span><b style="font-family:var(--f-display);font-size:1.8rem">{{ $c[1] }}</b></div>
        @endforeach
    </div>

    <h2 style="font-size:1.4rem;margin-bottom:.8rem">Paiements à vérifier</h2>
    @if ($pending->isEmpty())
        <p class="order-meta" style="margin-bottom:2rem">Aucun paiement en attente.</p>
    @else
        <div class="orders" style="margin-bottom:2rem">
            @foreach ($pending as $p)
                <div class="order-row" style="grid-template-columns:minmax(0,1fr) auto">
                    <div>
                        <div class="order-name">{{ $p->user->email }} : {{ $plans[$p->plan]['label'] }}, {{ number_format($p->amount, 0, ',', "\u{202F}") }} F</div>
                        <div class="order-meta">Réf. {{ $p->reference }} · {{ $p->proof ? 'Preuve : ' . $p->proof : 'pas encore de preuve' }} · {{ $p->created_at->format('d/m H:i') }}</div>
                    </div>
                    <div style="display:flex;gap:.5rem">
                        <form method="post" action="{{ route('admin.pay.confirm', $p) }}" onsubmit="return confirm('Confirmer ce paiement ?')">@csrf<button class="btn btn-indigo btn-sm" type="submit">Confirmer</button></form>
                        <form method="post" action="{{ route('admin.pay.reject', $p) }}" onsubmit="return confirm('Rejeter cette demande ?')">@csrf<button class="btn btn-ghost btn-sm" type="submit">Rejeter</button></form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    <h2 style="font-size:1.4rem;margin-bottom:.8rem">Dernières commandes en échec</h2>
    @if ($failed->isEmpty())
        <p class="order-meta">Aucun échec.</p>
    @else
        <div class="orders">
            @foreach ($failed as $o)
                <div class="order-row" style="grid-template-columns:minmax(0,1fr)">
                    <div class="order-name" style="white-space:normal">{{ $o->original_name }} <span class="order-meta">({{ $o->user->email }}, {{ $o->created_at->format('d/m H:i') }})</span></div>
                    <div class="order-meta" style="word-break:break-word">{{ $o->error_detail ?: 'Cause non enregistrée (voir storage/logs/laravel.log)' }}</div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
