<?php

namespace App\Services\Transcription;

interface TranscriptionProvider
{
    /** Transcrit un fichier audio (MP3) et retourne le texte brut. */
    public function transcribe(string $path, string $language = 'fr'): string;
}
