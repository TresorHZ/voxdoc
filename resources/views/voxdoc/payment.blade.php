@extends('voxdoc.layout')
@section('shell', 'app')
@section('title', 'Paiement - VoxDoc Africa')
@section('content')
@php($pc = config('voxdoc.payment'))
<div class="wrap page">
    <div class="page-head"><div><h1>Payer la formule {{ $plan['label'] }}</h1><p>{{ number_format($pay->amount, 0, ',', "\u{202F}") }} FCFA pour {{ $plan['stt_minutes'] }} minutes.</p></div></div>
    <div class="create-grid">
        <div class="panel">
            <h2 style="font-size:1.3rem;margin-bottom:1rem">Comment payer</h2>
            <ol class="prose" style="list-style:decimal;padding-left:1.3rem;display:grid;gap:.8rem">
                <li>Envoyez <b>{{ number_format($pay->amount, 0, ',', "\u{202F}") }} FCFA</b> par Mobile Money
                    @if ($pc['mtn']) au <b>{{ $pc['mtn'] }}</b> (MTN MoMo)@endif
                    @if ($pc['mtn'] && $pc['moov']) ou @endif
                    @if ($pc['moov']) au <b>{{ $pc['moov'] }}</b> (Moov Money)@endif
                    @if ($pc['holder']), au nom de <b>{{ $pc['holder'] }}</b>@endif.
                </li>
                <li>Si l'application le permet, écrivez la référence <b>{{ $pay->reference }}</b> dans le message du transfert.</li>
                <li>Revenez ici et indiquez le numéro avec lequel vous avez payé, ou l'identifiant de la transaction.</li>
            </ol>
            @if (!$pc['mtn'] && !$pc['moov'])
                <div class="msg msg-warn" style="margin-top:1rem">Les numéros de paiement ne sont pas encore renseignés dans la configuration.</div>
            @endif
        </div>
        <aside class="estimate" style="position:static">
            <h2>Référence</h2>
            <p class="calc-plan" style="font-size:1.8rem">{{ $pay->reference }}</p>
            @if ($pay->status === 'paid')
                <div class="msg msg-ok">Paiement confirmé. Vos minutes ont été ajoutées.</div>
                <a class="btn btn-indigo" href="{{ route('orders.create') }}">Envoyer un enregistrement</a>
            @elseif ($pay->status === 'rejected')
                <div class="msg msg-error">Cette demande a été rejetée. Contactez-nous si vous pensez à une erreur.</div>
            @elseif ($pay->proof)
                <div class="msg msg-ok">Preuve reçue : « {{ $pay->proof }} ». Vérification en cours, généralement sous quelques heures.</div>
            @else
                <form method="post" action="{{ route('payments.proof', $pay) }}" style="display:grid;gap:.7rem">
                    @csrf
                    <label for="proof" style="font-weight:700">Numéro payeur ou identifiant de transaction</label>
                    <input id="proof" name="proof" required maxlength="120" style="min-height:48px;padding:.6rem .9rem;border:2px solid var(--line);border-radius:12px;font:inherit">
                    @error('proof')<div class="msg msg-error">{{ $message }}</div>@enderror
                    <button class="btn btn-indigo" type="submit">J'ai payé</button>
                </form>
            @endif
            @if ($pc['whatsapp'])<a class="link-quiet" href="https://wa.me/{{ $pc['whatsapp'] }}">Un souci ? Écrivez-nous sur WhatsApp</a>@endif
        </aside>
    </div>
</div>
@endsection
