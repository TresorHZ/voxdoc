@extends('voxdoc.layout')
@section('title', 'VoxDoc Africa : transcrire un audio ou un vocal WhatsApp en texte')
@section('description', "Transformez un cours, une réunion ou un vocal WhatsApp en texte : transcription en français, résumé et points à retenir. 5 minutes offertes, sans carte bancaire.")
@section('head')
@php
$ld = json_encode([
    '@context' => 'https://schema.org',
    '@graph' => [
        ['@type' => 'WebSite', 'name' => 'VoxDoc Africa', 'url' => url('/'), 'inLanguage' => 'fr'],
        ['@type' => 'SoftwareApplication', 'name' => 'VoxDoc Africa', 'applicationCategory' => 'BusinessApplication', 'operatingSystem' => 'Web',
            'description' => "Transcription audio en français, résumé et points à retenir pour cours, réunions et vocaux WhatsApp.",
            'inLanguage' => 'fr',
            'offers' => array_values(array_map(fn ($p) => ['@type' => 'Offer', 'name' => $p['label'], 'price' => (string) $p['price'], 'priceCurrency' => 'XOF'], $plans))],
    ],
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
@endphp
<script type="application/ld+json">{!! $ld !!}</script>
@endsection
@section('content')

<section class="hero">
    <div class="wrap hero-grid">
        <div>
            <h1>Vos enregistrements, en texte clair.</h1>
            <p class="hero-lede">Envoyez un cours, une réunion ou un vocal WhatsApp. Vous recevez la transcription, un résumé et les points à retenir, prêts à relire et à partager.</p>
            <div class="hero-actions">
                @auth
                    <a class="btn btn-gold" href="{{ route('orders.create') }}">Envoyer un enregistrement</a>
                @else
                    <a class="btn btn-gold" href="{{ route('register') }}">Essayer gratuitement</a>
                @endauth
                <a class="btn btn-ghost-light" href="#fonctionnement">Voir comment ça marche</a>
            </div>
            <ul class="hero-points">
                <li>@include('voxdoc.partials.icon', ['n' => 'check', 's' => 20])<span>{{ $plans['decouverte']['stt_minutes'] }} minutes offertes à l'inscription, sans carte bancaire</span></li>
                <li>@include('voxdoc.partials.icon', ['n' => 'check', 's' => 20])<span>Vos minutes sont recréditées si le traitement échoue</span></li>
                <li>@include('voxdoc.partials.icon', ['n' => 'check', 's' => 20])<span>L'enregistrement d'origine est supprimé après traitement</span></li>
            </ul>
        </div>

        <div class="demo" id="demo" aria-label="Démonstration">
            <div class="demo-tabs" role="tablist" aria-label="Exemples">
                <button class="demo-tab" role="tab" type="button" aria-selected="true">Cours</button>
                <button class="demo-tab" role="tab" type="button" aria-selected="false">Réunion</button>
                <button class="demo-tab" role="tab" type="button" aria-selected="false">Vocal WhatsApp</button>
            </div>
            <div class="demo-player">
                <button class="play" type="button" aria-label="Rejouer la démonstration">@include('voxdoc.partials.icon', ['n' => 'play', 's' => 20])</button>
                <div class="wave" aria-hidden="true"></div>
                <span class="demo-time" aria-live="polite">Écoute…</span>
            </div>
            <div class="doc">
                <div class="doc-head"><span class="doc-title">Cours de comptabilité, chapitre 3</span><span class="doc-tag">Enregistrement de 42 min</span></div>
                <div class="doc-text"></div>
                <div class="doc-notes"></div>
            </div>
        </div>
    </div>
</section>
<div class="pagne" role="presentation"></div>

<section class="section" id="fonctionnement">
    <div class="wrap">
        <div class="section-head">
            <h2>Du fichier au document, en trois étapes</h2>
            <p class="section-intro">Pas de logiciel à installer. Tout se fait depuis votre téléphone ou votre ordinateur.</p>
        </div>
        <div class="steps">
            <div class="steps-line" aria-hidden="true"><b></b></div>
            <div class="step"><h3>Envoyez</h3><p>Déposez un fichier audio ou vidéo, ou transférez un vocal WhatsApp. Vous voyez tout de suite combien de minutes il va coûter.</p></div>
            <div class="step"><h3>Patientez quelques minutes</h3><p>Le traitement tourne en arrière-plan. Vous pouvez fermer la page : le résultat vous attend dans « Mes commandes ».</p></div>
            <div class="step"><h3>Relisez et téléchargez</h3><p>Résumé, points clés, à retenir, et la transcription complète. Copiez ou téléchargez le texte.</p></div>
        </div>
    </div>
</section>

<section class="section section-tint" id="usages">
    <div class="wrap">
        <div class="section-head">
            <h2>Pour tout ce que vous enregistrez</h2>
            <p class="section-intro">Faites glisser pour parcourir les usages.</p>
        </div>
        <div class="carousel" aria-roledescription="carrousel" aria-label="Usages">
            <div class="carousel-track">
                <article class="slide"><span class="slide-ico">@include('voxdoc.partials.icon', ['n' => 'book', 's' => 26])</span><h3>Cours et conférences</h3><p>Ne recopiez plus un cours de deux heures. Relisez le résumé, révisez les notions citées.</p><p class="slide-out">Vous obtenez : résumé, définitions et dates citées</p></article>
                <article class="slide"><span class="slide-ico">@include('voxdoc.partials.icon', ['n' => 'team', 's' => 26])</span><h3>Réunions</h3><p>Qui a décidé quoi, et qui fait quoi avant quand. Plus besoin de prendre des notes en parlant.</p><p class="slide-out">Vous obtenez : décisions, engagements, actions</p></article>
                <article class="slide"><span class="slide-ico">@include('voxdoc.partials.icon', ['n' => 'chat', 's' => 26])</span><h3>Vocaux WhatsApp</h3><p>Un vocal de trois minutes à écouter en public ? Lisez-le en vingt secondes.</p><p class="slide-out">Vous obtenez : le message écrit et l'essentiel</p></article>
                <article class="slide"><span class="slide-ico">@include('voxdoc.partials.icon', ['n' => 'interview', 's' => 26])</span><h3>Entretiens et interviews</h3><p>Retrouvez une phrase exacte sans réécouter l'enregistrement en entier.</p><p class="slide-out">Vous obtenez : transcription complète à relire</p></article>
            </div>
            <div class="carousel-bar">
                <div class="dots" role="group" aria-label="Position"></div>
                <div class="arrows">
                    <button class="arrow arrow-prev" type="button" aria-label="Précédent">@include('voxdoc.partials.icon', ['n' => 'left', 's' => 22])</button>
                    <button class="arrow arrow-next" type="button" aria-label="Suivant">@include('voxdoc.partials.icon', ['n' => 'right', 's' => 22])</button>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section" id="formules">
    <div class="wrap">
        <div class="section-head">
            <h2>Trouvez votre formule</h2>
            <p class="section-intro">Déplacez le curseur selon ce que vous enregistrez chaque mois.</p>
        </div>
        <div class="calc" id="calc" data-plans='@json($plans)'>
            <div>
                <p class="calc-big"><span id="calc-min">60</span><small>minutes par mois</small></p>
                <label class="sr-only" for="calc-range">Minutes d'enregistrements par mois</label>
                <input class="range" id="calc-range" type="range" min="0" max="400" step="5" value="60">
                <div class="range-scale"><span>0</span><span>200</span><span>400</span></div>
            </div>
            <div class="calc-out" aria-live="polite">
                <p class="calc-plan" id="calc-plan">Étudiant</p>
                <p class="calc-price" id="calc-price"></p>
                <ul class="calc-facts">
                    <li><span>Minutes incluses</span><b id="calc-f1"></b></li>
                    <li><span>Il vous en reste</span><b id="calc-f2"></b></li>
                    <li><span>Équivalent</span><b id="calc-f3"></b></li>
                </ul>
                <p class="calc-note" id="calc-note"></p>
            </div>
        </div>
        <div style="margin-top:3rem">@include('voxdoc.partials.plans')</div>
        <p class="plans-note">Tarifs de lancement : ils restent les mêmes tant que vous restez abonné. Le paiement par Mobile Money est en cours d'activation.</p>
    </div>
</section>

<section class="section section-tint">
    <div class="wrap">
        <div class="section-head"><h2>Vos enregistrements restent les vôtres</h2></div>
        <ul class="privacy">
            <li>@include('voxdoc.partials.icon', ['n' => 'trash', 's' => 30])<h3>Audio supprimé après traitement</h3><p>Dès que votre document est prêt, le fichier d'origine est effacé de nos serveurs.</p></li>
            <li>@include('voxdoc.partials.icon', ['n' => 'lock', 's' => 30])<h3>Textes privés et temporaires</h3><p>Seul votre compte y accède. Ils sont supprimés après {{ config('voxdoc.limits.retention_days') }} jours : téléchargez-les avant.</p></li>
            <li>@include('voxdoc.partials.icon', ['n' => 'wallet', 's' => 30])<h3>Vous ne payez pas un échec</h3><p>Si un traitement échoue, vos minutes sont recréditées automatiquement.</p></li>
        </ul>
        <p class="privacy-note">Pour transcrire et résumer, votre enregistrement est traité par des services d'intelligence artificielle de prestataires tiers. Évitez d'envoyer des contenus très sensibles.</p>
    </div>
</section>

<section class="section" id="questions">
    <div class="wrap">
        <div class="section-head"><h2>Questions fréquentes</h2></div>
        <div class="faq">
            @php($faq = [
                ['Quels fichiers puis-je envoyer ?', "Audio ou vidéo : mp3, m4a, wav, ogg, opus, mp4, webm, aac, flac, amr, 3gp. Les vocaux WhatsApp (.opus) fonctionnent. Maximum " . config('voxdoc.limits.max_minutes') . " minutes et " . (int) floor(config('voxdoc.limits.max_file_kb') / 1024) . " Mo par fichier."],
                ['Combien de temps faut-il attendre ?', "Quelques minutes en général. La page de résultat se met à jour toute seule, et vous pouvez la quitter : la commande reste dans « Mes commandes »."],
                ['La transcription est-elle exacte ?', "Elle est généralement bonne, mais une reconnaissance vocale automatique peut se tromper sur les noms propres, les accents marqués ou un enregistrement bruyant. Relisez avant d'utiliser le texte. Quand un passage est incompréhensible, le résumé l'indique plutôt que d'inventer."],
                ['Quelles langues sont comprises ?', "Le français pour l'instant."],
                ['Comment fonctionne le paiement ?', "Les minutes sont décomptées avant le traitement et recréditées si celui-ci échoue. La formule Découverte est gratuite. Le paiement par Mobile Money est en cours d'activation."],
                ['Que deviennent mes fichiers ?', "L'enregistrement d'origine est supprimé dès que le traitement est terminé. Les textes sont gardés " . config('voxdoc.limits.retention_days') . " jours pour que vous puissiez les télécharger, puis supprimés."],
            ])
            @foreach ($faq as $k => $item)
                <div class="faq-item">
                    <button class="faq-q" type="button" aria-expanded="false" aria-controls="faq-{{ $k }}" id="faq-q-{{ $k }}"><span>{{ $item[0] }}</span>@include('voxdoc.partials.icon', ['n' => 'plus', 's' => 24])</button>
                    <div class="faq-a" id="faq-{{ $k }}" role="region" aria-labelledby="faq-q-{{ $k }}"><div><p>{{ $item[1] }}</p></div></div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="wrap">
    <div class="cta-band">
        <h2>Essayez avec un vrai enregistrement.</h2>
        @auth
            <a class="btn btn-gold" href="{{ route('orders.create') }}">Envoyer un enregistrement</a>
        @else
            <a class="btn btn-gold" href="{{ route('register') }}">Créer mon compte gratuit</a>
        @endauth
    </div>
</section>
@endsection
