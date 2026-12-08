@extends('voxdoc.layout')
@section('title', $a['title'] . ' - VoxDoc Africa')
@section('description', $a['description'])
@section('head')
@php
$ld = json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'Article',
    'headline' => $a['title'],
    'description' => $a['description'],
    'inLanguage' => 'fr',
    'mainEntityOfPage' => url()->current(),
    'author' => ['@type' => 'Organization', 'name' => 'VoxDoc Africa'],
    'publisher' => ['@type' => 'Organization', 'name' => 'VoxDoc Africa'],
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
@endphp
<script type="application/ld+json">{!! $ld !!}</script>
@endsection
@section('content')
<article class="section">
    <div class="wrap">
        <a href="{{ route('tips.index') }}" class="link-quiet">&larr; Tous les conseils</a>
        <h1 style="font-size:clamp(1.9rem,4vw,3rem);font-weight:800;max-width:24ch;margin:1.2rem 0 .6rem">{{ $a['title'] }}</h1>
        <p class="order-meta" style="margin-bottom:2rem">{{ $a['read'] }} min de lecture</p>
        <div class="prose">
            @include('voxdoc.tips.articles.' . $slug)
        </div>

        <div class="cta-band" style="margin-top:3rem">
            <h2>Essayez avec votre propre enregistrement.</h2>
            @auth
                <a class="btn btn-gold" href="{{ route('orders.create') }}">Envoyer un enregistrement</a>
            @else
                <a class="btn btn-gold" href="{{ route('register') }}">{{ \App\Support\Plans::get('decouverte')['stt_minutes'] }} minutes offertes</a>
            @endauth
        </div>

        <h2 style="font-size:1.4rem;margin:3rem 0 1rem">À lire aussi</h2>
        <ul class="prose" style="list-style:none;padding:0">
            @foreach (\App\Support\Articles::all() as $s => $other)
                @if ($s !== $slug)
                    <li><a href="{{ route('tips.show', $s) }}" style="font-weight:700">{{ $other['title'] }}</a></li>
                @endif
            @endforeach
        </ul>
    </div>
</article>
@endsection
