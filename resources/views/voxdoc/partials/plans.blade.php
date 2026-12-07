@php($voice = config('voxdoc.features.voice'))
<div class="plans">
    @foreach ($plans as $key => $plan)
        <article class="plan {{ $key === 'complet' ? 'plan-dark' : '' }}" data-plan="{{ $key }}">
            <h3>{{ $plan['label'] }}</h3>
            <p class="plan-price">{{ $plan['price'] > 0 ? number_format($plan['price'], 0, ',', "\u{202F}") : '0' }}<small>FCFA{{ $plan['price'] > 0 ? ' / mois' : ', une seule fois' }}</small></p>
            <ul class="plan-list">
                <li>@include('voxdoc.partials.icon', ['n' => 'check', 's' => 18])<span><b>{{ $plan['stt_minutes'] }} minutes</b> d'enregistrements</span></li>
                <li>@include('voxdoc.partials.icon', ['n' => 'check', 's' => 18])<span>Transcription, résumé et points à retenir</span></li>
                <li>@include('voxdoc.partials.icon', ['n' => 'check', 's' => 18])<span>Export du texte à télécharger</span></li>
                @if ($plan['voice_minutes'] > 0)
                    <li class="{{ $voice ? '' : 'is-soon' }}">@include('voxdoc.partials.icon', ['n' => 'check', 's' => 18])<span>{{ $plan['voice_minutes'] }} min de lecture à voix haute @unless($voice)<span class="soon">Bientôt</span>@endunless</span></li>
                @endif
            </ul>
            @auth
                @if ($plan['price'] > 0)
                    <a class="btn {{ $key === 'complet' ? 'btn-gold' : 'btn-ghost' }}" href="{{ route('payments.start', $key) }}">Choisir {{ $plan['label'] }}</a>
                @else
                    <a class="btn btn-ghost" href="{{ route('orders.create') }}">Envoyer un enregistrement</a>
                @endif
            @else
                <a class="btn {{ $key === 'complet' ? 'btn-gold' : 'btn-ghost' }}" href="{{ route('register') }}">{{ $plan['price'] > 0 ? 'Commencer avec ' . $plan['label'] : 'Essayer gratuitement' }}</a>
            @endauth
        </article>
    @endforeach
</div>
