<?php

namespace App\Support;

/**
 * Découpe un texte en morceaux d'au plus $maxBytes octets (UTF-8),
 * en coupant de préférence entre les phrases. Google Text-to-Speech
 * limite chaque requête à 5 000 octets : on reste à 4 000 par prudence.
 */
final class TextChunker
{
    /** @return string[] */
    public static function chunk(string $text, int $maxBytes = 4000): array
    {
        $text = trim((string) preg_replace('/\s+/u', ' ', $text));
        if ($text === '') {
            return [];
        }

        $sentences = preg_split('/(?<=[.!?…])\s+/u', $text, -1, PREG_SPLIT_NO_EMPTY) ?: [$text];
        $chunks = [];
        $cur = '';

        foreach ($sentences as $sentence) {
            foreach (self::splitLong($sentence, $maxBytes) as $piece) {
                if ($cur === '') {
                    $cur = $piece;
                } elseif (strlen($cur) + 1 + strlen($piece) <= $maxBytes) {
                    $cur .= ' ' . $piece;
                } else {
                    $chunks[] = $cur;
                    $cur = $piece;
                }
            }
        }
        if ($cur !== '') {
            $chunks[] = $cur;
        }
        return $chunks;
    }

    /** @return string[] */
    private static function splitLong(string $s, int $max): array
    {
        if (strlen($s) <= $max) {
            return [$s];
        }
        $out = [];
        $cur = '';
        foreach (explode(' ', $s) as $w) {
            if ($w === '') {
                continue;
            }
            while (strlen($w) > $max) {            // mot géant : coupe sûre en UTF-8
                if ($cur !== '') {
                    $out[] = $cur;
                    $cur = '';
                }
                $part = mb_strcut($w, 0, $max, 'UTF-8');
                $out[] = $part;
                $w = substr($w, strlen($part));
            }
            if ($w === '') {
                continue;
            }
            if ($cur === '') {
                $cur = $w;
            } elseif (strlen($cur) + 1 + strlen($w) <= $max) {
                $cur .= ' ' . $w;
            } else {
                $out[] = $cur;
                $cur = $w;
            }
        }
        if ($cur !== '') {
            $out[] = $cur;
        }
        return $out;
    }
}
