<?php

namespace App\Providers;

use App\Services\CreditService;
use App\Services\Transcription\DeepgramProvider;
use App\Services\Transcription\GroqProvider;
use App\Services\Transcription\TranscriptionProvider;
use App\Services\Tts\GoogleTtsProvider;
use App\Services\Tts\TtsProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class VoxdocServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Changer de prestataire = changer VOXDOC_STT dans .env.
        $this->app->bind(TranscriptionProvider::class, function () {
            $c = config('voxdoc.transcription');
            return match ($c['driver']) {
                'groq' => new GroqProvider((string) $c['groq_key'], $c['groq_model']),
                default => new DeepgramProvider((string) $c['deepgram_key'], $c['deepgram_model']),
            };
        });

        $this->app->bind(TtsProvider::class, function () {
            $c = config('voxdoc.tts');
            return new GoogleTtsProvider((string) $c['google_key'], $c['language_code'], $c['voices']);
        });
    }

    public function boot(): void
    {
        // Essai gratuit à l'inscription.
        // ATTENTION : sans vérification du numéro de téléphone, quelqu'un peut créer
        // plusieurs comptes pour multiplier les essais gratuits. À durcir avant le lancement.
        Event::listen(Registered::class, function (Registered $event) {
            app(CreditService::class)->grantPlan($event->user, 'decouverte');
        });
    }
}
