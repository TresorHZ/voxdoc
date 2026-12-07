<?php

namespace App\Services;

use Symfony\Component\Process\Process;

/** Durée et conversion audio via ffprobe / ffmpeg (à installer sur le serveur). */
class AudioTools
{
    /** Durée en secondes, ou null si le fichier n'est pas un audio/vidéo lisible. */
    public function duration(string $path): ?float
    {
        $p = new Process([
            'ffprobe', '-v', 'error', '-show_entries', 'format=duration',
            '-of', 'default=noprint_wrappers=1:nokey=1', $path,
        ]);
        $p->setTimeout(60);
        $p->run();
        if (!$p->isSuccessful()) {
            return null;
        }
        $v = trim($p->getOutput());
        return is_numeric($v) ? (float) $v : null;
    }

    /** Convertit vers un MP3 mono léger (vocaux WhatsApp .opus, vidéos, etc.). Retourne le chemin du MP3. */
    public function toMp3(string $src): string
    {
        $out = $src . '.mp3';
        $p = new Process(['ffmpeg', '-y', '-i', $src, '-vn', '-ac', '1', '-ar', '16000', '-b:a', '48k', $out]);
        $p->setTimeout(600);
        $p->run();
        if (!$p->isSuccessful()) {
            throw new \RuntimeException('Conversion audio impossible.');
        }
        return $out;
    }
}
