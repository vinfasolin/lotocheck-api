<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('game_checks', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('lottery_game_id')->constrained('lottery_games')->cascadeOnDelete();
            $table->foreignId('lottery_result_id')->constrained('lottery_results')->cascadeOnDelete();
            $table->unsignedBigInteger('contest_number')->index();
            $table->json('checked_numbers');
            $table->json('drawn_numbers');
            $table->json('hit_numbers');
            $table->unsignedSmallInteger('hits_count');
            $table->string('prize_label')->nullable();
            $table->decimal('prize_amount', 12, 2)->nullable();
            $table->boolean('has_prize')->default(false)->index();
            $table->boolean('is_mirror')->default(false);
            $table->timestamp('notified_at')->nullable();
            $table->timestamp('checked_at')->nullable();
            $table->timestamps();

            $table->unique(['lottery_game_id', 'lottery_result_id', 'is_mirror'], 'game_result_mirror_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('game_checks');
    }
};
