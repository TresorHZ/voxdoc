@extends('voxdoc.layout')
@section('title', 'Conseils - VoxDoc Africa')
@section('description', "Guides pratiques pour transcrire un vocal WhatsApp, résumer un cours enregistré ou faire le compte rendu d'une réunion.")
@section('content')
<section class="section">
    <div class="wrap">
        <div class="section-head">
            <h1 style="font-size:clamp(2rem,4.4vw,3.4rem);font-weight:800;max-width:18ch">Conseils pratiques</h1>
            <p class="section-intro">Des guides courts pour gagner du temps avec vos enregistrements.</p>
        </div>
        <div class="plans">
            @foreach ($articles as $slug => $a)
                <article class="plan">
                    <h2 style="font-size:1.35rem;line-height:1.2"><a href="{{ route('tips.show', $slug) }}" style="color:inherit;text-decoration:none">{{ $a['title'] }}</a></h2>
                    <p style="color:var(--muted)">{{ $a['description'] }}</p>
                    <span class="order-meta">{{ $a['read'] }} min de lecture</span>
                    <a class="btn btn-ghost" href="{{ route('tips.show', $slug) }}">Lire le guide</a>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endsection
