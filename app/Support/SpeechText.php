<?php

namespace App\Support;

/**
 * Transforme le Markdown d'un résumé en texte agréable à lire à voix haute :
 * pas de symboles lus à l'oreille, une pause (point) à la fin de chaque ligne.
 */
final class SpeechText
{
    public static function fromMarkdown(string $md): string
    {
        $t = (string) preg_replace('/```.*?```/s', '', $md);
        $t = (string) preg_replace('/\[([^\]]+)\]\([^)]+\)/u', '$1', $t);   // [texte](lien) -> texte

        $lines = [];
        foreach (preg_split('/\R/u', $t) ?: [] as $line) {
            $line = trim($line);
            $line = (string) preg_replace('/^#{1,6}\s*/u', '', $line);        // titres
            $line = (string) preg_replace('/^[-*•]\s+/u', '', $line);         // puces
            $line = (string) preg_replace('/^\d+[.)]\s+/u', '', $line);       // listes numérotées
            $line = str_replace(['*', '`', '#'], '', $line);
            $line = trim($line);
            if ($line === '') {
                continue;
            }
            if (!preg_match('/[.!?…:;]$/u', $line)) {
                $line .= '.';
            }
            $lines[] = $line;
        }
        return trim((string) preg_replace('/\s+/u', ' ', implode(' ', $lines)));
    }
}
