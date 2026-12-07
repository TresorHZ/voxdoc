@extends('voxdoc.layout')
@section('shell', 'app')
@section('title', 'Mes commandes - VoxDoc Africa')
@section('content')
<div class="wrap page">
    <div class="page-head">
        <div><h1>Mes commandes</h1><p>Il vous reste <b>{{ auth()->user()->stt_minutes }} minutes</b>.</p></div>
        <a class="btn btn-indigo" href="{{ route('orders.create') }}">Nouvelle commande</a>
    </div>
    @if ($orders->isEmpty())
        <div class="empty">
            <h2>Envoyez votre premier enregistrement</h2>
            <p>Un cours, une réunion ou un vocal WhatsApp : en quelques minutes, vous obtenez le texte et l'essentiel.</p>
            <a class="btn btn-gold" href="{{ route('orders.create') }}">Envoyer un enregistrement</a>
        </div>
    @else
        <div class="orders">
            @foreach ($orders as $order)
                @php($label = ['pending' => 'En attente', 'processing' => 'En cours', 'done' => 'Terminé', 'failed' => 'Échec'][$order->status] ?? $order->status)
                <a class="order-row" href="{{ route('orders.show', $order) }}">
                    <span class="order-name">{{ $order->original_name }}</span>
                    <span class="badge badge-{{ $order->status }}">{{ $label }}</span>
                    <span class="order-meta">{{ $order->created_at->format('d/m/Y H:i') }}</span>
                </a>
            @endforeach
        </div>
    @endif
</div>
@endsection
