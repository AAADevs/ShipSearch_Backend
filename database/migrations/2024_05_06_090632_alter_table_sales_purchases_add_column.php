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
        if(!Schema::hasColumns('sales_purchases',[
            'dwt_unit_id',
            'cargo_capacity_unit_id',
            'light_weight_unit_id'
        ]))
        {
            Schema::table('sales_purchases', function (Blueprint $table) {
                $table->integer('dwt_unit_id')->nullable();
                $table->integer('cargo_capacity_unit_id')->nullable();
                $table->integer('light_weight_unit_id')->nullable();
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
