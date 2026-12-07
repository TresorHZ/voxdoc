@extends('voxdoc.layout')
@section('title', "Conditions d'utilisation - VoxDoc Africa")
@section('content')
@php($lg = config('voxdoc.legal'))
<section class="section"><div class="wrap"><div class="prose">
    <h1 style="font-size:clamp(2rem,4vw,3rem);font-weight:800">Conditions d'utilisation</h1>
    <p class="order-meta">Dernière mise à jour : {{ date('d/m/Y') }}</p>

    <h2>Qui sommes-nous</h2>
    <p>VoxDoc Africa est un service édité par {{ $lg['editor'] }}, {{ $lg['city'] }}.@if($lg['email']) Contact : <a href="mailto:{{ $lg['email'] }}">{{ $lg['email'] }}</a>.@endif</p>

    <h2>Le service</h2>
    <p>VoxDoc transforme un enregistrement audio ou vidéo en texte : transcription, résumé et points à retenir. Ces résultats sont produits automatiquement par des outils d'intelligence artificielle. Ils peuvent contenir des erreurs (noms propres, accents, passages bruyants). Vous devez les relire avant de les utiliser, en particulier pour un usage professionnel, scolaire ou juridique.</p>

    <h2>Votre compte</h2>
    <p>Vous êtes responsable de la confidentialité de vos identifiants et des commandes passées avec votre compte. Une seule formule gratuite d'essai est offerte par personne.</p>

    <h2>Minutes, paiement et remboursement</h2>
    <ul>
        <li>Les minutes d'une commande sont décomptées de votre solde avant le traitement, à la minute entamée.</li>
        <li>Si le traitement échoue, les minutes sont recréditées automatiquement.</li>
        <li>Les minutes non utilisées d'une formule mensuelle ne sont pas reportées.</li>
        <li>Les formules payantes sont réglées par Mobile Money. Le paiement est validé manuellement après vérification et les minutes sont ajoutées à votre compte à ce moment.</li>
        <li>Les tarifs de lancement peuvent évoluer pour les nouveaux abonnés ; ils restent inchangés pour un abonné qui reste abonné.</li>
    </ul>

    <h2>Ce que vous pouvez envoyer</h2>
    <p>Vous ne devez envoyer que des enregistrements que vous avez le droit de traiter. Si des personnes parlent dans l'enregistrement, c'est à vous d'avoir leur accord lorsque la loi ou le contexte l'exige. Il est interdit d'utiliser le service pour des contenus illégaux, pour harceler, ou pour enregistrer quelqu'un à son insu dans le but de lui nuire.</p>

    <h2>Disponibilité</h2>
    <p>Nous faisons le maximum pour que le service fonctionne en continu, mais nous ne pouvons pas le garantir sans interruption. Il peut dépendre de prestataires tiers.</p>

    <h2>Responsabilité</h2>
    <p>Le service est fourni « en l'état ». Dans la mesure permise par la loi, notre responsabilité est limitée au montant que vous avez payé pour la commande concernée. Nous ne sommes pas responsables des décisions prises sur la seule base d'un texte généré automatiquement.</p>

    <h2>Suspension</h2>
    <p>Nous pouvons suspendre un compte en cas d'usage contraire à ces conditions.</p>
</div></div></section>
@endsection
