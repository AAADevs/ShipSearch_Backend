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
        Schema::create('cargos', function (Blueprint $table) {
            $table->increments('id');
            $table->string('cargo_id')->nullable();
            $table->integer('cargo_type_id')->nullable();
            $table->string('laycan_date_from')->nullable();
            $table->string('laycan_date_to')->nullable();
            $table->string('loading_region_ids')->nullable();
            $table->string('loading_country_ids')->nullable();
            $table->string('loading_port_ids')->nullable();
            $table->string('discharge_region_ids')->nullable();
            $table->string('discharge_country_ids')->nullable();
            $table->string('discharge_port_ids')->nullable();
            $table->string('max_height')->nullable();
            $table->integer('max_height_unit_id')->nullable();
            $table->string('max_loa')->nullable();
            $table->integer('max_loa_unit_id')->nullable();
            $table->string('stowage_factor')->nullable();
            $table->integer('stowage_factor_unit_id')->nullable();
            $table->string('commission')->nullable();
            $table->string('quantity')->nullable();
            $table->integer('quantity_unit_id')->nullable();
            $table->string('gear_lifting_capacity')->nullable();
            $table->integer('gear_lifting_capacity_unit_id')->nullable();
            $table->string('loading_rate')->nullable();
            $table->integer('loading_rate_unit_id')->nullable();
            $table->string('dispatch_rate')->nullable();
            $table->integer('dispatch_rate_unit_id')->nullable();
            $table->tinyInteger('over_age')->nullable();
            $table->tinyInteger('loading_equipment_required')->nullable();
            $table->tinyInteger('discharge_equipment_required')->nullable();
            $table->tinyInteger('combinable_cargo')->nullable();
            $table->tinyInteger('hazmat')->nullable();
            $table->text('loading_equipment_notes')->nullable();
            $table->text('discharge_equipment_notes')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cargos');
    }
};
