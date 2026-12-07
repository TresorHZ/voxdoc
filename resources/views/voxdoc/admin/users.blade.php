@extends('voxdoc.layout')
@section('shell', 'app')
@section('title', 'Utilisateurs - VoxDoc Africa')
@section('content')
<div class="wrap page">
    <div class="page-head"><div><h1>Utilisateurs</h1></div><a class="btn btn-ghost" href="{{ route('admin.index') }}">&larr; Administration</a></div>
    <form method="get" style="display:flex;gap:.6rem;margin-bottom:1.2rem;flex-wrap:wrap">
        <input name="q" value="{{ $q }}" placeholder="E-mail, nom ou téléphone" aria-label="Rechercher" style="flex:1;min-width:200px;min-height:48px;padding:.6rem .9rem;border:2px solid var(--line);border-radius:12px;font:inherit">
        <button class="btn btn-indigo" type="submit">Chercher</button>
    </form>
    <div class="orders">
        @foreach ($users as $u)
            <div class="order-row" style="grid-template-columns:minmax(0,1fr) auto">
                <div>
                    <div class="order-name">{{ $u->name }} <span class="order-meta">{{ $u->email }}{{ $u->phone ? ' · ' . $u->phone : '' }}</span></div>
                    <div class="order-meta">Formule : {{ $u->plan ?? 'aucune' }} · {{ $u->stt_minutes }} min · {{ $u->voice_minutes }} min voix · inscrit le {{ $u->created_at->format('d/m/Y') }}</div>
                </div>
                <form method="post" action="{{ route('admin.grant', $u) }}" style="display:flex;gap:.4rem" onsubmit="return confirm('Ajouter cette formule à {{ $u->email }} ?')">
                    @csrf
                    <select name="plan" aria-label="Formule" style="min-height:40px;border:2px solid var(--line);border-radius:10px;padding:0 .5rem;font:inherit">
                        @foreach ($plans as $k => $pl)<option value="{{ $k }}" @if($k==='etudiant') selected @endif>{{ $pl['label'] }}</option>@endforeach
                    </select>
                    <button class="btn btn-ghost btn-sm" type="submit">Créditer</button>
                </form>
            </div>
        @endforeach
        @if ($users->isEmpty())<div class="order-row"><span class="order-meta">Aucun résultat.</span></div>@endif
    </div>
</div>
@endsection
