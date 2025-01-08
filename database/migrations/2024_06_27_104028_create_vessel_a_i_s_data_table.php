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
        Schema::create('vessel_a_i_s_data', function (Blueprint $table) {
            $table->id();
            $table->string('node_id')->nullable();
            $table->string('node_updateTimestamp')->nullable();
            $table->string('staticData_aisClass')->nullable();
            $table->string('staticData_callsign')->nullable();
            $table->string('staticData_dimensions_a')->nullable();
            $table->string('staticData_dimensions_b')->nullable();
            $table->string('staticData_dimensions_c')->nullable();
            $table->string('staticData_dimensions_d')->nullable();
            $table->string('staticData_dimensions_length')->nullable();
            $table->string('staticData_dimensions_width')->nullable();
            $table->string('staticData_flag')->nullable();
            $table->string('staticData_imo')->nullable();
            $table->string('staticData_mmsi')->nullable();
            $table->string('staticData_name')->nullable();
            $table->string('staticData_shipSubType')->nullable();
            $table->string('staticData_shipType')->nullable();
            $table->string('staticData_timestamp')->nullable();
            $table->string('staticData_updateTimestamp')->nullable();
            $table->string('characteristics_basic_capacity_deadweight')->nullable();
            $table->string('characteristics_basic_capacity_grossTonnage')->nullable();
            $table->string('characteristics_basic_history_builtYear')->nullable();
            $table->string('characteristics_basic_vesselTypeAndTrading_vesselSubtype')->nullable();
            $table->string('lastPositionUpdate_accuracy')->nullable();
            $table->string('lastPositionUpdate_collectionType')->nullable();
            $table->string('lastPositionUpdate_course')->nullable();
            $table->string('lastPositionUpdate_heading')->nullable();
            $table->string('lastPositionUpdate_latitude')->nullable();
            $table->string('lastPositionUpdate_longitude')->nullable();
            $table->string('lastPositionUpdate_maneuver')->nullable();
            $table->string('lastPositionUpdate_navigationalStatus')->nullable();
            $table->string('lastPositionUpdate_rot')->nullable();
            $table->string('lastPositionUpdate_speed')->nullable();
            $table->string('lastPositionUpdate_timestamp')->nullable();
            $table->string('lastPositionUpdate_updateTimestamp')->nullable();
            $table->string('currentVoyage_destination')->nullable();
            $table->string('currentVoyage_draught')->nullable();
            $table->string('currentVoyage_eta')->nullable();
            $table->string('currentVoyage_matchedPort_matchScore')->nullable();
            $table->string('currentVoyage_matchedPort_port_unlocode')->nullable();
            $table->string('currentVoyage_matchedPort_port_name')->nullable();
            $table->string('currentVoyage_matchedPort_port_centerPoint_latitude')->nullable();
            $table->string('currentVoyage_matchedPort_port_centerPoint_longitude')->nullable();
            $table->string('currentVoyage_timestamp')->nullable();
            $table->string('currentVoyage_updateTimestamp')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vessel_a_i_s_data');
    }
};
