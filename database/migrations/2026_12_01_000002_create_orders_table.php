<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('status', 16)->default('pending');   // pending, processing, done, failed
            $table->string('original_name');
            $table->string('audio_path')->nullable();
            $table->unsignedInteger('duration_seconds')->default(0);
            $table->unsignedInteger('stt_minutes_charged')->default(0);
            $table->unsignedInteger('voice_minutes_charged')->default(0);
            $table->boolean('want_voice')->default(false);
            $table->string('voice_gender', 8)->default('female');
            $table->longText('transcript')->nullable();
            $table->longText('summary')->nullable();
            $table->string('voice_path')->nullable();
            $table->string('note', 255)->nullable();            // ex. voix tronquée faute de crédits
            $table->string('error', 500)->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
            $table->index(['user_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
