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
        if (!Schema::hasColumns('sales_purchases', [
            'bunker_capacity_unit_gal_id',
            'bunker_capacity_two',
            'bunker_capacity_two_unit_id',
            'bunker_capacity_two_unit_gal_id',
            'bunker_capacity_three',
            'bunker_capacity_three_unit_id',
            'bunker_capacity_three_unit_gal_id',
        ])) {
            Schema::table('sales_purchases', function (Blueprint $table) {
                $table->tinyInteger('bunker_capacity_unit_gal_id')->nullable();
                $table->text('bunker_capacity_two')->nullable();
                $table->tinyInteger('bunker_capacity_two_unit_id')->nullable();
                $table->tinyInteger('bunker_capacity_two_unit_gal_id')->nullable();
                $table->text('bunker_capacity_three')->nullable();
                $table->tinyInteger('bunker_capacity_three_unit_id')->nullable();
                $table->tinyInteger('bunker_capacity_three_unit_gal_id')->nullable();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sales_purchases', function (Blueprint $table) {
            //
        });
    }
};
