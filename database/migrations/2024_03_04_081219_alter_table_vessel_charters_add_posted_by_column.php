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
        if(!Schema::hasColumn('vessel_charters' , 'posted_by_id'))
        {
            Schema::table('vessel_charters', function (Blueprint $table) {
                $table->string('posted_by_id')->nullable();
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
