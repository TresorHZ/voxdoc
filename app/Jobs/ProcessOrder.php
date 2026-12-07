<?php

namespace App\Jobs;

use App\Models\Order;
use App\Services\AudioTools;
use App\Services\CreditService;
use App\Services\InsufficientCredits;
use App\Services\SummaryService;
use App\Services\Transcription\TranscriptionProvider;
use App\Services\Tts\TtsProvider;
use App\Support\Plans;
use App\Support\SpeechText;
use App\Support\TextChunker;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Throwable;

class ProcessOrder implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $timeout = 1200;
    public int $tries = 1;   // pas de relance automatique : chaque essai coûte de l'argent

    public function __construct(public Order $order)
    {
    }

    public function handle(
        TranscriptionProvider $stt,
        SummaryService $summary,
        TtsProvider $tts,
        AudioTools $audio,
        CreditService $credits,
    ): void {
        $order = $this->order->fresh();
        if (!$order || $order->status !== 'pending') {
            return;   // déjà traité : on ne facture jamais deux fois
        }
        $order->update(['status' => 'processing']);

        $disk = Storage::disk('local');
        $user = $order->user;
        $voiceCharged = 0;
        $voiceDone = false;
        $mp3 = null;

        try {
            $mp3 = $audio->toMp3($disk->path($order->audio_path));

            $transcript = trim($stt->transcribe($mp3, config('voxdoc.transcription.language')));
            if ($transcript === '') {
                throw new \RuntimeException('Aucune parole détectée dans le fichier.');
            }
            $order->update(['transcript' => $transcript]);

            // Un échec du résumé ne doit pas faire perdre la transcription déjà obtenue (et facturée).
            $notes = [];
            $markdown = null;
            try {
                $markdown = $summary->summarize($transcript);
                $order->update(['summary' => $markdown]);
            } catch (Throwable $e) {
                Log::warning('Résumé en échec', ['order' => $order->id, 'error' => $e->getMessage()]);
                $notes[] = 'Le résumé est indisponible pour le moment. Votre transcription est disponible ci-dessous.';
            }

            if ($order->want_voice) {
                if ($markdown === null) {
                    $notes[] = "Audio non généré : il dépend du résumé.";
                } else {
                    [$voicePath, $voiceCharged, $note] = $this->makeVoice($order, $markdown, $tts, $credits);
                    $voiceDone = $voicePath !== null;
                    $order->update([
                        'voice_path' => $voicePath,
                        'voice_minutes_charged' => $voiceCharged,
                    ]);
                    if ($note) {
                        $notes[] = $note;
                    }
                }
            }

            $order->update([
                'status' => 'done',
                'note' => $notes ? mb_substr(implode(' ', $notes), 0, 255) : null,
            ]);

            // Confidentialité : l'enregistrement d'origine n'est pas conservé une fois traité.
            $disk->delete($order->audio_path);
            $order->update(['audio_path' => null]);
        } catch (Throwable $e) {
            Log::error('ProcessOrder a échoué', ['order' => $order->id, 'error' => $e->getMessage()]);

            // Remboursement : le client ne paie pas un traitement qui a échoué.
            $credits->refundStt($user, $order->stt_minutes_charged);
            if (!$voiceDone) {
                $credits->refundVoice($user, $voiceCharged);
            }
            $order->update([
                'status' => 'failed',
                'stt_minutes_charged' => 0,
                'voice_minutes_charged' => $voiceDone ? $voiceCharged : 0,
                'error' => 'Le traitement a échoué. Vos minutes ont été recréditées.',
                'error_detail' => mb_substr($e->getMessage(), 0, 500),
            ]);
        } finally {
            if ($mp3 && is_file($mp3)) {
                @unlink($mp3);
            }
        }
    }

    /** @return array{0:?string,1:int,2:?string} [chemin du MP3, minutes facturées, note] */
    private function makeVoice(Order $order, string $markdown, TtsProvider $tts, CreditService $credits): array
    {
        $user = $order->user->fresh();
        $perMin = config('voxdoc.tts.chars_per_minute');
        $maxChars = Plans::maxCharsForBalance((int) $user->voice_minutes, $perMin);

        if ($maxChars <= 0) {
            return [null, 0, 'Audio non généré : aucune minute de voix dans votre formule.'];
        }

        // On lit autant de texte que le solde le permet, en s'arrêtant entre deux morceaux.
        $kept = [];
        $count = 0;
        foreach (TextChunker::chunk(SpeechText::fromMarkdown($markdown)) as $chunk) {
            $len = mb_strlen($chunk);
            if ($count + $len > $maxChars) {
                break;
            }
            $kept[] = $chunk;
            $count += $len;
        }
        if ($kept === []) {
            return [null, 0, 'Audio non généré : solde de voix insuffisant.'];
        }
        $truncated = $count < mb_strlen(implode(' ', TextChunker::chunk(SpeechText::fromMarkdown($markdown))));

        $minutes = Plans::voiceMinutesFromChars($count, $perMin);
        try {
            $credits->debitVoice($order->user, $minutes);
        } catch (InsufficientCredits) {
            return [null, 0, 'Audio non généré : solde de voix insuffisant.'];
        }

        try {
            $binary = '';
            foreach ($kept as $chunk) {
                $binary .= $tts->synthesize($chunk, $order->voice_gender);
            }
        } catch (Throwable $e) {
            $credits->refundVoice($order->user, $minutes);
            Log::error('Voix en échec', ['order' => $order->id, 'error' => $e->getMessage()]);
            return [null, 0, "Audio non généré (erreur du service de voix). Minutes de voix recréditées."];
        }

        $path = "voice/{$order->user_id}/{$order->id}.mp3";
        Storage::disk('local')->put($path, $binary);

        return [$path, $minutes, $truncated ? 'Audio partiel : votre solde de minutes de voix ne couvrait pas tout le texte.' : null];
    }
}
