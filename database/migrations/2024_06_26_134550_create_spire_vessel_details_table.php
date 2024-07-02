<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('spire_vessel_details', function (Blueprint $table) {
            $table->id();
            $table->string('node_id')->nullable();
            $table->string('updateTimestamp')->nullable();
            $table->text('staticData')->nullable();
            $table->text('characteristics')->nullable();
            $table->text('lastPositionUpdate')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('spire_vessel_details');
    }
};
