<?php

namespace App\Services;

use App\Models\User;
use App\Support\Plans;
use Illuminate\Support\Facades\DB;

/**
 * Gestion des soldes de minutes. Chaque débit est fait dans une transaction
 * avec verrou, pour qu'un client ne puisse pas dépenser deux fois le même solde.
 */
class CreditService
{
    public function debitStt(User $user, int $minutes): void
    {
        $this->debit($user, 'stt_minutes', $minutes);
    }

    public function debitVoice(User $user, int $minutes): void
    {
        $this->debit($user, 'voice_minutes', $minutes);
    }

    public function refundStt(User $user, int $minutes): void
    {
        if ($minutes > 0) {
            User::whereKey($user->id)->increment('stt_minutes', $minutes);
        }
    }

    public function refundVoice(User $user, int $minutes): void
    {
        if ($minutes > 0) {
            User::whereKey($user->id)->increment('voice_minutes', $minutes);
        }
    }

    /** Ajoute les minutes d'une formule (appelé après un paiement confirmé ou à l'inscription). */
    public function grantPlan(User $user, string $planKey): void
    {
        $plan = Plans::get($planKey);
        DB::transaction(function () use ($user, $plan, $planKey) {
            $u = User::whereKey($user->id)->lockForUpdate()->firstOrFail();
            $u->plan = $planKey;
            $u->stt_minutes += $plan['stt_minutes'];
            $u->voice_minutes += $plan['voice_minutes'];
            $u->save();
        });
    }

    private function debit(User $user, string $column, int $minutes): void
    {
        if ($minutes <= 0) {
            return;
        }
        DB::transaction(function () use ($user, $column, $minutes) {
            $u = User::whereKey($user->id)->lockForUpdate()->firstOrFail();
            if (!Plans::hasEnough((int) $u->{$column}, $minutes)) {
                throw new InsufficientCredits(
                    "Crédits insuffisants : il faut {$minutes} min, il en reste {$u->{$column}}."
                );
            }
            $u->decrement($column, $minutes);
        });
    }
}
