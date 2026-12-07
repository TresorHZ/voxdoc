@extends('voxdoc.layout')
@section('title', 'Tarifs - VoxDoc Africa')
@section('description', 'Formules VoxDoc : 5 minutes gratuites, puis 1 500 FCFA ou 4 000 FCFA par mois pour transcrire vos cours, réunions et vocaux WhatsApp.')
@section('content')
<section class="section">
    <div class="wrap">
        <div class="section-head">
            <h1 style="font-size:clamp(2rem,4.4vw,3.4rem);font-weight:800;max-width:18ch">Des tarifs simples, pensés pour nos budgets</h1>
            <p class="section-intro">Ce sont des tarifs de lancement : ils restent les mêmes tant que vous restez abonné. Vos minutes sont décomptées avant le traitement et recréditées si celui-ci échoue.</p>
        </div>
        @include('voxdoc.partials.plans')
        <p class="plans-note">Fichiers de {{ config('voxdoc.limits.max_minutes') }} minutes maximum. L'enregistrement d'origine est supprimé dès la fin du traitement ; les textes sont conservés {{ config('voxdoc.limits.retention_days') }} jours puis supprimés. Le paiement par Mobile Money est en cours d'activation.</p>
    </div>
</section>
@endsection
