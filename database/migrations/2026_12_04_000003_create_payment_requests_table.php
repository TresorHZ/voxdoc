<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('payment_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('plan', 16);
            $table->unsignedInteger('amount');
            $table->string('reference', 16)->unique();
            $table->string('status', 12)->default('pending');   // pending, paid, rejected
            $table->string('proof', 120)->nullable();           // n° de transaction ou numéro payeur saisi par le client
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
            $table->index(['status', 'created_at']);
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->string('error_detail', 500)->nullable()->after('error');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('error_detail');
        });
        Schema::dropIfExists('payment_requests');
    }
};
