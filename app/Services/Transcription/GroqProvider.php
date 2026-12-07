<?php

namespace App\Services\Transcription;

use Illuminate\Support\Facades\Http;

class GroqProvider implements TranscriptionProvider
{
    public function __construct(private string $key, private string $model = 'whisper-large-v3-turbo')
    {
    }

    public function transcribe(string $path, string $language = 'fr'): string
    {
        $response = Http::timeout(600)
            ->withToken($this->key)
            ->attach('file', fopen($path, 'r'), basename($path))
            ->post('https://api.groq.com/openai/v1/audio/transcriptions', [
                'model' => $this->model,
                'language' => $language,
                'response_format' => 'json',
            ]);

        $response->throw();

        return (string) $response->json('text', '');
    }
}
