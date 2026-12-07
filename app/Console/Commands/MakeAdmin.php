<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class MakeAdmin extends Command
{
    protected $signature = 'voxdoc:admin {email}';
    protected $description = "Donne l'accès à l'administration à un utilisateur existant";

    public function handle(): int
    {
        $user = User::where('email', $this->argument('email'))->first();
        if (!$user) {
            $this->error('Utilisateur introuvable : créez d\'abord le compte sur le site.');
            return self::FAILURE;
        }
        $user->forceFill(['is_admin' => true])->save();
        $this->info("{$user->email} est maintenant administrateur.");
        return self::SUCCESS;
    }
}
