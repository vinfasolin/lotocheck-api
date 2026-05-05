<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lottery_results', function (Blueprint $table): void {
            $table->id();
            $table->string('lottery_type')->index();
            $table->unsignedBigInteger('contest_number');
            $table->date('draw_date')->nullable();
            $table->json('numbers');
            $table->json('prizes')->nullable();
            $table->json('raw_payload')->nullable();
            $table->timestamp('synced_at')->nullable();
            $table->timestamps();

            $table->unique(['lottery_type', 'contest_number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lottery_results');
    }
};
