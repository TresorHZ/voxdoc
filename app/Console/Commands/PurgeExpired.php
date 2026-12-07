<?php

namespace App\Console\Commands;

use App\Models\Order;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class PurgeExpired extends Command
{
    protected $signature = 'voxdoc:purge';
    protected $description = 'Supprime les fichiers et textes des commandes dont la durée de conservation est dépassée';

    public function handle(): int
    {
        $disk = Storage::disk('local');
        $count = 0;

        Order::whereNotNull('expires_at')->where('expires_at', '<', now())->chunkById(100, function ($orders) use ($disk, &$count) {
            foreach ($orders as $order) {
                foreach (array_filter([$order->audio_path, $order->voice_path]) as $path) {
                    $disk->delete($path);
                }
                $order->delete();
                $count++;
            }
        });

        $this->info("{$count} commande(s) supprimée(s).");
        return self::SUCCESS;
    }
}
