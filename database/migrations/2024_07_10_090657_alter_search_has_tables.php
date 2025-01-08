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
        Schema::table('search_has_regions', function (Blueprint $table) {
            $table->string('search_id')->nullable()->change();
        });

        Schema::table('search_has_countries', function (Blueprint $table) {
            $table->string('search_id')->nullable()->change();
        });

        Schema::table('search_has_ports', function (Blueprint $table) {
            $table->string('search_id')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('search_has_regions', function (Blueprint $table) {
            //
        });
    }
};
