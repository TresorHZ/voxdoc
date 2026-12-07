@extends('voxdoc.layout')
@section('shell', 'app')
@section('title', 'Commande - VoxDoc Africa')
@section('content')
@php($md = fn ($t) => \Illuminate\Support\Str::markdown($t, ['html_input' => 'escape', 'allow_unsafe_links' => false]))
@php($working = in_array($order->status, ['pending', 'processing'], true))
<div class="wrap page">
    <a href="{{ route('orders.index') }}" class="link-quiet">&larr; Mes commandes</a>
    <div class="page-head" style="margin-top:1rem">
        <div>
            <h1 style="word-break:break-word">{{ $order->original_name }}</h1>
            <div class="meta-row">
                @if ($order->duration_seconds)<span class="meta-chip">{{ intdiv($order->duration_seconds, 60) }} min {{ str_pad($order->duration_seconds % 60, 2, '0', STR_PAD_LEFT) }} s</span>@endif
                <span class="meta-chip">{{ $order->created_at->format('d/m/Y H:i') }}</span>
            </div>
        </div>
    </div>

    @if ($working)
        <div class="progress" id="watch" data-url="{{ route('orders.status', $order) }}">
            <h2 style="font-size:1.4rem">Traitement en cours</h2>
            <p class="order-meta">Vous pouvez quitter cette page : la commande reste dans « Mes commandes ».</p>
            <ol class="stepper" id="stepper">
                <li class="is-now"><i>&#10003;</i>Lecture de l'enregistrement</li>
                <li><i>&#10003;</i>Transcription</li>
                <li><i>&#10003;</i>Résumé et points à retenir</li>
            </ol>
        </div>
    @elseif ($order->status === 'failed')
        <div class="msg msg-error">{{ $order->error }} <a href="{{ route('orders.create') }}">Réessayer avec un nouveau fichier</a></div>
    @endif

    @if ($order->note)<div class="msg msg-warn" style="margin-bottom:1.2rem">{{ $order->note }}</div>@endif

    @if ($order->summary || $order->transcript || $order->voice_path)
        <div class="tabs" role="tablist" aria-label="Résultats">
            @if ($order->summary)<button class="tab" role="tab" type="button" aria-selected="true" aria-controls="p-summary">Résumé</button>@endif
            @if ($order->transcript)<button class="tab" role="tab" type="button" aria-selected="{{ $order->summary ? 'false' : 'true' }}" aria-controls="p-transcript">Transcription</button>@endif
            @if ($order->voice_path)<button class="tab" role="tab" type="button" aria-selected="false" aria-controls="p-voice">Version audio</button>@endif
        </div>

        @if ($order->summary)
            <section class="panel" id="p-summary" role="tabpanel">
                <div class="panel-actions">
                    <button class="btn btn-ghost btn-sm" type="button" data-copy="summary-text">Copier</button>
                    <a class="btn btn-ghost btn-sm" href="{{ route('orders.file', [$order, 'summary']) }}">Télécharger</a>
                </div>
                <div class="prose" id="summary-text">{!! $md($order->summary) !!}</div>
            </section>
        @endif
        @if ($order->transcript)
            <section class="panel" id="p-transcript" role="tabpanel" @if($order->summary) hidden @endif>
                <div class="panel-actions">
                    <button class="btn btn-ghost btn-sm" type="button" data-copy="transcript-text">Copier</button>
                    <a class="btn btn-ghost btn-sm" href="{{ route('orders.file', [$order, 'transcript']) }}">Télécharger</a>
                </div>
                <div class="prose-plain" id="transcript-text">{{ $order->transcript }}</div>
            </section>
        @endif
        @if ($order->voice_path)
            <section class="panel" id="p-voice" role="tabpanel" hidden>
                <div class="panel-actions"><a class="btn btn-ghost btn-sm" href="{{ route('orders.file', [$order, 'voice']) }}">Télécharger le MP3</a></div>
                <audio controls style="width:100%" src="{{ route('orders.stream', $order) }}"></audio>
            </section>
        @endif
        <p class="order-meta" style="margin-top:1.2rem">Ces textes seront supprimés le {{ $order->expires_at?->format('d/m/Y') }}. Téléchargez-les avant cette date.</p>
    @endif
</div>
@endsection
