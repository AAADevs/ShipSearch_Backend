<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Default cargo type → vessel type compatibility scores (0.0–1.0).
     * Keys: cargo_type_id => [vessel_type_id => score, ...]
     */
    private function defaultCompatMap(): array
    {
        return [
            1 => [1 => 1.0, 6 => 0.85, 10 => 0.9, 17 => 0.5], // Bulk
            2 => [4 => 1.0, 6 => 0.6, 10 => 0.7, 17 => 0.4], // Containers 20ft
            3 => [4 => 1.0, 6 => 0.6, 10 => 0.7, 17 => 0.4],
            4 => [4 => 1.0, 6 => 0.6, 10 => 0.7, 17 => 0.4],
            5 => [4 => 1.0, 6 => 0.6, 10 => 0.7, 17 => 0.4],
            6 => [9 => 1.0, 6 => 0.5, 17 => 0.4], // Livestock
            7 => [8 => 1.0, 2 => 0.7, 3 => 0.8, 17 => 0.4], // LPG/LNG
            8 => [6 => 0.9, 10 => 0.85, 4 => 0.6, 17 => 0.5], // Pallets
            9 => [2 => 0.9, 3 => 1.0, 17 => 0.4], // Petroleum/Oil
            10 => [6 => 0.95, 10 => 0.95, 1 => 0.7, 17 => 0.6], // Project
            11 => [15 => 1.0, 14 => 0.85, 6 => 0.6, 17 => 0.4], // Ro-Lo
            12 => [14 => 1.0, 15 => 0.85, 6 => 0.5, 17 => 0.4], // Ro-Ro
            13 => [14 => 1.0, 6 => 0.7, 10 => 0.6, 17 => 0.5], // Vehicles
            14 => [17 => 1.0, 6 => 0.5, 10 => 0.5], // Other
        ];
    }

    public function up(): void
    {
        Schema::create('cargo_vessel_type_compat', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('cargo_type_id');
            $table->unsignedInteger('vessel_type_id');
            $table->decimal('score', 3, 2)->default(0);
            $table->timestamps();

            $table->unique(['cargo_type_id', 'vessel_type_id'], 'cargo_vessel_type_unique');
            $table->index('cargo_type_id');
            $table->index('vessel_type_id');
        });

        $rows = [];
        $now = now();
        foreach ($this->defaultCompatMap() as $cargoTypeId => $vesselScores) {
            foreach ($vesselScores as $vesselTypeId => $score) {
                $rows[] = [
                    'cargo_type_id' => $cargoTypeId,
                    'vessel_type_id' => $vesselTypeId,
                    'score' => $score,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }

        if (!empty($rows)) {
            DB::table('cargo_vessel_type_compat')->insert($rows);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('cargo_vessel_type_compat');
    }
};
