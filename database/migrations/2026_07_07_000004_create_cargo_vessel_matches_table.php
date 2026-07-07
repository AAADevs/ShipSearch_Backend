<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cargo_vessel_matches', function (Blueprint $table) {
            $table->id();
            $table->string('cargo_id', 64);
            $table->string('vessel_id', 64);
            $table->string('direction', 32)->comment('cargo_to_vessel|vessel_to_cargo');
            $table->decimal('score', 5, 2);
            $table->json('factor_breakdown')->nullable();
            $table->unsignedInteger('settings_version')->default(1);
            $table->timestamp('computed_at');
            $table->timestamps();

            $table->unique(['cargo_id', 'vessel_id', 'direction'], 'cargo_vessel_direction_unique');
            $table->index(['cargo_id', 'direction', 'score']);
            $table->index(['vessel_id', 'direction', 'score']);
            $table->index('computed_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cargo_vessel_matches');
    }
};
