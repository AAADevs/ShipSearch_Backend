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
        Schema::create('sales_purchase_search_entries', function (Blueprint $table) {
            $table->increments('id');
            $table->string('vessel_type_id')->nullable();
            $table->string('region_ids')->nullable();
            $table->string('ports_ids')->nullable();
            $table->string('country_ids')->nullable();
            $table->string('date_available')->nullable();
            $table->string('last_date_of_operation')->nullable();
            $table->string('light_weight')->nullable();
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
        Schema::dropIfExists('sales_purchase_search_entries');
    }
};
