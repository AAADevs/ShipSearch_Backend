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
        Schema::create('cargo_search_entries', function (Blueprint $table) {
            $table->increments('id');
            $table->string('cargo_type_id')->nullable();
            $table->string('laycan_date_from')->nullable();
            $table->string('laycan_date_to')->nullable();
            $table->string('loading_region_ids')->nullable();
            $table->string('loading_country_ids')->nullable();
            $table->string('loading_ports_ids')->nullable();
            $table->string('discharge_region_ids')->nullable();
            $table->string('discharge_country_ids')->nullable();
            $table->string('discharge_ports_ids')->nullable();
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
        Schema::dropIfExists('cargo_search_entries');
    }
};
