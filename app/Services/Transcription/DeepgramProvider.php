<?php

namespace App\Services\Transcription;

use Illuminate\Support\Facades\Http;

class DeepgramProvider implements TranscriptionProvider
{
    public function __construct(private string $key, private string $model = 'nova-3')
    {
    }

    public function transcribe(string $path, string $language = 'fr'): string
    {
        $query = http_build_query([
            'model' => $this->model,
            'language' => $language,
            'smart_format' => 'true',
            'punctuate' => 'true',
        ]);

        $response = Http::timeout(600)
            ->withHeaders(['Authorization' => 'Token ' . $this->key])
            ->withBody(file_get_contents($path), 'audio/mpeg')
            ->post('https://api.deepgram.com/v1/listen?' . $query);

        $response->throw();

        return (string) data_get($response->json(), 'results.channels.0.alternatives.0.transcript', '');
    }
}
