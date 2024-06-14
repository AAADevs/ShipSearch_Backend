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
        Schema::create('vessel_charter_search_entries', function (Blueprint $table) {
            $table->increments('id');
            $table->string('charter_type_id')->nullable();
            $table->string('vessel_type_id')->nullable();
            $table->string('region_ids')->nullable();
            $table->string('country_ids')->nullable();
            $table->string('ports_ids')->nullable();
            $table->string('laycan_date_from')->nullable();
            $table->string('laycan_date_to')->nullable();
            $table->string('dwt_from')->nullable();
            $table->string('dwt_to')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->string('user_identifier')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vessel_charter_search_entries');
    }
};
