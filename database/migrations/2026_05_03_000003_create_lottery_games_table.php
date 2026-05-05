<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lottery_games', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('lottery_type')->index();
            $table->string('name');
            $table->json('numbers');
            $table->json('mirror_numbers')->nullable();
            $table->boolean('use_mirror')->default(false);
            $table->boolean('notify_by_email')->default(false);
            $table->string('alert_email')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->unsignedBigInteger('last_checked_contest')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'lottery_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lottery_games');
    }
};
