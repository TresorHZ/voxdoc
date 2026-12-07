<?php

namespace App\Http\Controllers;

use App\Jobs\ProcessOrder;
use App\Models\Order;
use App\Services\AudioTools;
use App\Services\CreditService;
use App\Services\InsufficientCredits;
use App\Support\Plans;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        return view('voxdoc.index', [
            'orders' => Order::where('user_id', $request->user()->id)->latest()->limit(50)->get(),
        ]);
    }

    public function create()
    {
        return view('voxdoc.create', [
            'maxMinutes' => config('voxdoc.limits.max_minutes'),
            'maxFileMb' => (int) floor(config('voxdoc.limits.max_file_kb') / 1024),
        ]);
    }

    public function store(Request $request, AudioTools $audio, CreditService $credits)
    {
        if (!config('voxdoc.features.voice')) {
            $request->request->remove('want_voice');
        }
        $data = $request->validate([
            'file' => ['required', 'file', 'mimes:mp3,m4a,wav,ogg,opus,oga,mp4,webm,aac,flac,amr,3gp',
                'max:' . config('voxdoc.limits.max_file_kb')],
            'want_voice' => ['sometimes', 'boolean'],
            'voice_gender' => ['required_with:want_voice', 'in:female,male'],
        ], [
            'file.required' => 'Choisissez un fichier audio ou vidéo.',
            'file.file' => "Le fichier n'a pas pu être envoyé.",
            'file.uploaded' => "Le fichier n'a pas pu être envoyé : il dépasse peut-être la limite de taille du serveur.",
            'file.mimes' => "Format non accepté. Formats acceptés : mp3, m4a, wav, ogg, opus, mp4, webm, aac, flac, amr, 3gp.",
            'file.max' => 'Fichier trop volumineux (25 Mo maximum).',
            'voice_gender.required_with' => 'Choisissez une voix féminine ou masculine.',
            'voice_gender.in' => 'Choisissez une voix féminine ou masculine.',
        ]);

        $user = $request->user();
        $file = $request->file('file');
        $path = $file->store('uploads/' . $user->id, 'local');
        $disk = Storage::disk('local');

        $seconds = $audio->duration($disk->path($path));
        if ($seconds === null) {
            $disk->delete($path);
            return back()->withErrors(['file' => "Ce fichier n'est pas un audio ou une vidéo lisible."]);
        }
        $maxMinutes = config('voxdoc.limits.max_minutes');
        if ($seconds > $maxMinutes * 60) {
            $disk->delete($path);
            return back()->withErrors(['file' => "Fichier trop long : {$maxMinutes} minutes au maximum."]);
        }

        $minutes = Plans::minutesFromSeconds($seconds);
        try {
            $credits->debitStt($user, $minutes);   // paiement AVANT traitement
        } catch (InsufficientCredits $e) {
            $disk->delete($path);
            return back()->withErrors(['file' => $e->getMessage()]);
        }

        $order = Order::create([
            'user_id' => $user->id,
            'original_name' => mb_substr($file->getClientOriginalName(), 0, 255),
            'audio_path' => $path,
            'duration_seconds' => (int) round($seconds),
            'stt_minutes_charged' => $minutes,
            'want_voice' => (bool) ($data['want_voice'] ?? false),
            'voice_gender' => $data['voice_gender'] ?? 'female',
            'expires_at' => now()->addDays(config('voxdoc.limits.retention_days')),
        ]);

        ProcessOrder::dispatch($order);

        return redirect()->route('orders.show', $order);
    }

    public function show(Request $request, Order $order)
    {
        abort_unless($order->user_id === $request->user()->id, 404);
        return view('voxdoc.show', ['order' => $order]);
    }

    /** État de la commande (interrogé par la page de résultat). */
    public function status(Request $request, Order $order)
    {
        abort_unless($order->user_id === $request->user()->id, 404);
        return response()->json(['status' => $order->status, 'finished' => $order->isFinished()]);
    }

    /** Téléchargement : type = transcript | summary | voice */
    public function file(Request $request, Order $order, string $type)
    {
        abort_unless($order->user_id === $request->user()->id, 404);

        if ($type === 'voice') {
            abort_unless($order->voice_path && Storage::disk('local')->exists($order->voice_path), 404);
            return Storage::disk('local')->download($order->voice_path, "voxdoc-{$order->id}.mp3");
        }

        $content = match ($type) {
            'transcript' => $order->transcript,
            'summary' => $order->summary,
            default => abort(404),
        };
        abort_if($content === null || $content === '', 404);

        return response()->streamDownload(
            fn () => print($content),
            "voxdoc-{$order->id}-{$type}." . ($type === 'summary' ? 'md' : 'txt'),
            ['Content-Type' => 'text/plain; charset=UTF-8']
        );
    }

    /** Lecture directe de la voix dans la page (flux protégé par l'authentification). */
    public function stream(Request $request, Order $order)
    {
        abort_unless($order->user_id === $request->user()->id, 404);
        abort_unless($order->voice_path && Storage::disk('local')->exists($order->voice_path), 404);
        return Storage::disk('local')->response($order->voice_path, null, ['Content-Type' => 'audio/mpeg']);
    }
}
