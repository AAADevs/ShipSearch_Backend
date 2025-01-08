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
        Schema::create('vessel_charters', function (Blueprint $table) {
            $table->increments('id');
            $table->string('vessel_id')->nullable();
            $table->string('vessel_name')->nullable();
            $table->string('laycan_date_from')->nullable();
            $table->string('laycan_date_to')->nullable();
            $table->string('region_id')->nullable();
            $table->string('country_id')->nullable();
            $table->string('port_id')->nullable();
            $table->string('vessel_type_id')->nullable();
            $table->string('charter_type_id')->nullable();
            $table->string('built_year')->nullable();
            $table->string('imo_number')->nullable();
            $table->string('call_sign')->nullable();
            $table->string('cargo_capacity')->nullable();
            $table->string('gears')->nullable();
            $table->string('grain_capacity')->nullable();
            $table->string('grain_capacity_unit_id')->nullable();
            $table->string('bale_capacity')->nullable();
            $table->string('bale_capacity_unit_id')->nullable();
            $table->string('lane_meters')->nullable();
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
            $table->string('classed_by')->nullable();
            $table->string('p_and_i_club')->nullable();
            $table->string('dwt')->nullable();
            $table->string('dwt_unit_id')->nullable();
            $table->string('dwcc')->nullable();
            $table->string('dwcc_unit_id')->nullable();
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
            $table->string('container_capacity_20_ft')->nullable();
            $table->string('container_capacity_20_ft_unit_id')->nullable();
            $table->string('container_capacity_40_ft')->nullable();
            $table->string('container_capacity_40_ft_unit_id')->nullable();
            $table->string('container_capacity_40_hc')->nullable();
            $table->string('container_capacity_40_hc_unit_id')->nullable();
            $table->string('container_capacity_reefer')->nullable();
            $table->string('container_capacity_reefer_unit_id')->nullable();
            $table->text('additional_notes')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vessel_charters');
    }
};
