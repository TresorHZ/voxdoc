@extends('voxdoc.layout')
@section('title', 'Politique de confidentialité - VoxDoc Africa')
@section('content')
@php($lg = config('voxdoc.legal'))
<section class="section"><div class="wrap"><div class="prose">
    <h1 style="font-size:clamp(2rem,4vw,3rem);font-weight:800">Politique de confidentialité</h1>
    <p class="order-meta">Dernière mise à jour : {{ date('d/m/Y') }}</p>

    <h2>Les données que nous gardons</h2>
    <ul>
        <li><b>Compte :</b> nom, adresse e-mail, mot de passe (stocké de façon chiffrée) et, si vous le donnez, numéro de téléphone.</li>
        <li><b>Commandes :</b> nom du fichier, durée, transcription et résumé.</li>
        <li><b>Paiements :</b> formule choisie, montant, référence et le numéro ou l'identifiant de transaction que vous indiquez.</li>
    </ul>

    <h2>Combien de temps</h2>
    <ul>
        <li>L'enregistrement d'origine est supprimé dès la fin du traitement.</li>
        <li>La transcription et le résumé sont supprimés {{ config('voxdoc.limits.retention_days') }} jours après la commande.</li>
        <li>Les données de compte et de paiement sont gardées tant que votre compte existe, puis le temps nécessaire à nos obligations comptables.</li>
    </ul>

    <h2>Prestataires qui traitent votre enregistrement</h2>
    <p>Pour transcrire et résumer, le contenu de votre enregistrement est envoyé à des services d'intelligence artificielle fournis par des prestataires tiers (reconnaissance vocale et modèle de langage). Ces prestataires sont situés hors du Bénin. N'envoyez pas de contenu dont vous ne souhaitez pas qu'il soit traité de cette manière.</p>

    <h2>Qui voit vos textes</h2>
    <p>Seul votre compte y accède depuis le site. Un administrateur du service peut consulter des informations techniques (par exemple la cause d'un échec) pour dépanner, mais n'a pas besoin de lire vos textes pour cela.</p>

    <h2>Vos droits</h2>
    <p>Vous pouvez demander l'accès à vos données, leur correction ou la suppression de votre compte.@if($lg['email']) Écrivez à <a href="mailto:{{ $lg['email'] }}">{{ $lg['email'] }}</a>.@endif Vous pouvez aussi saisir l'autorité béninoise de protection des données personnelles.</p>

    <h2>Cookies</h2>
    <p>Le site n'utilise que les cookies nécessaires à votre connexion. Aucun cookie publicitaire.</p>
</div></div></section>
@endsection
