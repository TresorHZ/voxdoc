<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Services\CreditService;
use App\Support\Plans;
use Illuminate\Console\Command;

class GrantCredits extends Command
{
    protected $signature = 'voxdoc:grant {email} {plan : decouverte, etudiant ou complet}';
    protected $description = "Ajoute les minutes d'une formule à un utilisateur (après un paiement vérifié à la main)";

    public function handle(CreditService $credits): int
    {
        $plan = $this->argument('plan');
        if (!isset(Plans::all()[$plan])) {
            $this->error('Formule inconnue. Choix : ' . implode(', ', array_keys(Plans::all())));
            return self::FAILURE;
        }
        $user = User::where('email', $this->argument('email'))->first();
        if (!$user) {
            $this->error('Utilisateur introuvable.');
            return self::FAILURE;
        }
        $credits->grantPlan($user, $plan);
        $user->refresh();
        $this->info("OK : {$user->email} a maintenant {$user->stt_minutes} min de transcription et {$user->voice_minutes} min de voix.");
        return self::SUCCESS;
    }
}
