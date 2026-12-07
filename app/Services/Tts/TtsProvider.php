<?php

namespace App\Services\Tts;

interface TtsProvider
{
    /** Synthétise un texte court (un morceau) et retourne les octets MP3. $gender : 'female' ou 'male'. */
    public function synthesize(string $text, string $gender): string;
}
