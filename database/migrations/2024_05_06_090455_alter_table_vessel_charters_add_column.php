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
        if(!Schema::hasColumn('vessel_charters' , 'cargo_capacity_unit_id'))
        {
            Schema::table('vessel_charters', function (Blueprint $table) {
                $table->integer('cargo_capacity_unit_id')->nullable();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vessel_charters', function (Blueprint $table) {
            //
        });
    }
};
