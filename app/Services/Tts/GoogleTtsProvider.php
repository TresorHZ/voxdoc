<?php

namespace App\Services\Tts;

use Illuminate\Support\Facades\Http;

class GoogleTtsProvider implements TtsProvider
{
    /** @param array{female:string,male:string} $voices */
    public function __construct(
        private string $key,
        private string $languageCode,
        private array $voices,
    ) {
    }

    public function synthesize(string $text, string $gender): string
    {
        $voice = $this->voices[$gender] ?? $this->voices['female'];

        $response = Http::timeout(120)
            ->withQueryParameters(['key' => $this->key])
            ->post('https://texttospeech.googleapis.com/v1/text:synthesize', [
                'input' => ['text' => $text],
                'voice' => ['languageCode' => $this->languageCode, 'name' => $voice],
                'audioConfig' => ['audioEncoding' => 'MP3'],
            ]);

        $response->throw();

        $audio = base64_decode((string) $response->json('audioContent', ''), true);
        if ($audio === false || $audio === '') {
            throw new \RuntimeException('Réponse audio vide.');
        }
        return $audio;
    }
}
