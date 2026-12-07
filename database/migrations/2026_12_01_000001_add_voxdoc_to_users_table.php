<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone', 32)->nullable()->unique();      // pour limiter les essais gratuits (vérification à ajouter)
            $table->string('plan', 32)->default('decouverte');
            $table->unsignedInteger('stt_minutes')->default(0);     // solde transcription + résumé
            $table->unsignedInteger('voice_minutes')->default(0);   // solde audio généré
            $table->boolean('is_admin')->default(false);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['phone', 'plan', 'stt_minutes', 'voice_minutes', 'is_admin']);
        });
    }
};
