<?php

namespace App\Support;

/** Liste des articles « Conseils » (le texte de chacun est dans resources/views/voxdoc/tips/articles). */
class Articles
{
    public static function all(): array
    {
        return [
            'transcrire-vocal-whatsapp-en-texte' => [
                'title' => 'Comment transcrire un vocal WhatsApp en texte',
                'description' => "Un vocal trop long ou impossible à écouter ? Voici comment récupérer un message vocal WhatsApp et le lire en texte, en quelques minutes.",
                'read' => 4,
            ],
            'resumer-un-cours-enregistre' => [
                'title' => 'Comment résumer un cours enregistré',
                'description' => "Deux heures de cours enregistré à réviser ? Transformez l'enregistrement en transcription, résumé et points à retenir, puis révisez plus vite.",
                'read' => 5,
            ],
            'compte-rendu-reunion-enregistrement' => [
                'title' => "Faire le compte rendu d'une réunion à partir d'un enregistrement",
                'description' => "Décisions, actions, responsables : comment tirer un compte rendu clair d'une réunion enregistrée, sans tout réécouter.",
                'read' => 5,
            ],
        ];
    }

    public static function find(string $slug): ?array
    {
        return self::all()[$slug] ?? null;
    }
}
