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
        Schema::create('sales_purchases', function (Blueprint $table) {
            $table->increments('id');
            $table->string('vessel_sale_id')->nullable();
            $table->string('region_id')->nullable();
            $table->string('country_id')->nullable();
            $table->string('port_id')->nullable();
            $table->string('vessel_type_id')->nullable();
            $table->string('date_available')->nullable();
            $table->string('last_operation_date')->nullable();
            $table->string('built_year')->nullable();
            $table->string('last_dd')->nullable();
            $table->string('last_ss')->nullable();
            $table->string('classification')->nullable();
            $table->string('dwt')->nullable();
            $table->string('light_weight')->nullable();
            $table->string('main_engine')->nullable();
            $table->string('aux_engines')->nullable();
            $table->string('ifo_consumption_empty')->nullable();
            $table->string('ifo_consumption_empty_unit_id')->nullable();
            $table->string('ifo_consumption_laden')->nullable();
            $table->string('ifo_consumption_laden_unit_id')->nullable();
            $table->string('ifo_consumption_port')->nullable();
            $table->string('ifo_consumption_port_unit_id')->nullable();
            $table->string('mgo_consumption_empty')->nullable();
            $table->string('mgo_consumption_empty_unit_id')->nullable();
            $table->string('mgo_consumption_laden')->nullable();
            $table->string('mgo_consumption_laden_unit_id')->nullable();
            $table->string('mgo_consumption_port')->nullable();
            $table->string('mgo_consumption_port_unit_id')->nullable();
            $table->string('bow_thruster')->nullable();
            $table->string('gears')->nullable();
            $table->string('propellers')->nullable();
            $table->string('cargo_capacity')->nullable();
            $table->string('grain_capacity')->nullable();
            $table->string('grain_capacity_unit_id')->nullable();
            $table->string('bale_capacity')->nullable();
            $table->string('bale_capacity_unit_id')->nullable();
            $table->string('bunker_capacity')->nullable();
            $table->string('bunker_capacity_unit_id')->nullable();
            $table->string('speed_ballast')->nullable();
            $table->string('speed_ballast_unit_id')->nullable();
            $table->string('speed_laden')->nullable();
            $table->string('speed_laden_unit_id')->nullable();
            $table->string('gross_tonnage')->nullable();
            $table->string('gross_tonnage_unit_id')->nullable();
            $table->string('net_tonnage')->nullable();
            $table->string('net_tonnage_unit_id')->nullable();
            $table->string('loa_max')->nullable();
            $table->string('loa_max_unit_id')->nullable();
            $table->string('beam_max')->nullable();
            $table->string('beam_max_unit_id')->nullable();
            $table->string('summer_draft')->nullable();
            $table->string('summer_draft_unit_id')->nullable();
            $table->string('fresh_water_draft')->nullable();
            $table->string('fresh_water_draft_unit_id')->nullable();
            $table->string('holds')->nullable();
            $table->string('hatch')->nullable();
            $table->string('cover_type')->nullable();
            $table->string('price')->nullable();
            $table->string('price_unit_id')->nullable();
            $table->tinyInteger('in_service')->nullable();
            $table->text('additional_notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sales_purchases');
    }
};
