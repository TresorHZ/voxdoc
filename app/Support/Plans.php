<?php

namespace App\Support;

/**
 * Formules et règles de facturation en minutes.
 * Classe volontairement sans dépendance à Laravel (testable seule).
 *
 * Les prix sont des PRIX DE LANCEMENT à tester auprès de vrais clients.
 */
final class Plans
{
    public const CATALOG = [
        'decouverte' => [
            'label' => 'Découverte',
            'price' => 0,
            'stt_minutes' => 5,      // transcription + résumé
            'voice_minutes' => 0,    // audio généré
        ],
        'etudiant' => [
            'label' => 'Étudiant',
            'price' => 1500,
            'stt_minutes' => 120,
            'voice_minutes' => 0,
        ],
        'complet' => [
            'label' => 'Complet',
            'price' => 4000,
            'stt_minutes' => 300,
            'voice_minutes' => 30,
        ],
    ];

    public static function all(): array
    {
        return self::CATALOG;
    }

    public static function get(string $key): array
    {
        if (!isset(self::CATALOG[$key])) {
            throw new \InvalidArgumentException("Formule inconnue : {$key}");
        }
        return self::CATALOG[$key];
    }

    /** Minutes facturées pour une durée en secondes (arrondi à la minute supérieure). */
    public static function minutesFromSeconds(float $seconds): int
    {
        return $seconds <= 0 ? 0 : (int) ceil($seconds / 60);
    }

    /** Minutes de voix facturées pour un nombre de caractères. */
    public static function voiceMinutesFromChars(int $chars, int $charsPerMinute = 1000): int
    {
        return $chars <= 0 ? 0 : (int) ceil($chars / max(1, $charsPerMinute));
    }

    /** Nombre maximal de caractères qu'un solde de minutes de voix permet de lire. */
    public static function maxCharsForBalance(int $voiceMinutes, int $charsPerMinute = 1000): int
    {
        return max(0, $voiceMinutes) * max(1, $charsPerMinute);
    }

    public static function hasEnough(int $balance, int $needed): bool
    {
        return $needed >= 0 && $balance >= $needed;
    }
}
