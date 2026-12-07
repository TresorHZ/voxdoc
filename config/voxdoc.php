<?php

return [
    // Transcription : 'deepgram' ou 'groq'
    'transcription' => [
        'driver' => env('VOXDOC_STT', 'deepgram'),
        'deepgram_key' => env('DEEPGRAM_API_KEY'),
        'deepgram_model' => env('DEEPGRAM_MODEL', 'nova-3'),
        'groq_key' => env('GROQ_API_KEY'),
        'groq_model' => env('GROQ_STT_MODEL', 'whisper-large-v3-turbo'),
        'language' => env('VOXDOC_LANG', 'fr'),
    ],

    // Résumé : tout service compatible « chat completions » (Groq, OpenAI, etc.)
    'llm' => [
        'base_url' => env('LLM_BASE_URL', 'https://api.groq.com/openai/v1'),
        'key' => env('LLM_API_KEY'),
        // Nom de modèle à VÉRIFIER dans la documentation du prestataire.
        'model' => env('LLM_MODEL', 'llama-3.3-70b-versatile'),
    ],

    // Voix : Google Cloud Text-to-Speech (clé d'API)
    'tts' => [
        'google_key' => env('GOOGLE_TTS_API_KEY'),
        'language_code' => 'fr-FR',
        // Noms de voix à VÉRIFIER (et écouter) dans la console Google avant usage.
        'voices' => [
            'female' => env('TTS_VOICE_FEMALE', 'fr-FR-Chirp3-HD-Aoede'),
            'male' => env('TTS_VOICE_MALE', 'fr-FR-Chirp3-HD-Charon'),
        ],
        'chars_per_minute' => (int) env('TTS_CHARS_PER_MINUTE', 1000),
    ],

    // La voix reste masquée tant que VOXDOC_VOICE=true n'est pas défini dans .env
    'features' => [
        'voice' => (bool) env('VOXDOC_VOICE', false),
    ],

    // Paiement manuel Mobile Money (en attendant l'intégration automatique)
    'payment' => [
        'holder' => env('PAY_HOLDER', ''),        // nom du titulaire du compte
        'mtn' => env('PAY_MTN', ''),              // numéro MTN MoMo
        'moov' => env('PAY_MOOV', ''),            // numéro Moov Money
        'whatsapp' => env('PAY_WHATSAPP', ''),    // numéro WhatsApp d'assistance (chiffres seuls, ex. 229XXXXXXXX)
    ],

    // Mentions légales : à renseigner dans .env
    'legal' => [
        'editor' => env('LEGAL_EDITOR', 'VoxDoc Africa'),
        'email' => env('LEGAL_EMAIL', ''),
        'city' => env('LEGAL_CITY', 'Cotonou, Bénin'),
    ],

    'limits' => [
        'max_minutes' => (int) env('VOXDOC_MAX_MINUTES', 60),
        'max_file_kb' => (int) env('VOXDOC_MAX_FILE_KB', 25600),
        'retention_days' => (int) env('VOXDOC_RETENTION_DAYS', 7),
    ],
];
