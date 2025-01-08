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
        Schema::table('companies', function (Blueprint $table) {
            $table->uuid('id')->change();
        });

        Schema::table('cargos', function (Blueprint $table) {
            $table->uuid('id')->change();
        });

        Schema::table('cargo_search_entries', function (Blueprint $table) {
            $table->uuid('id')->change();
        });

        Schema::table('contact_us', function (Blueprint $table) {
            $table->uuid('id')->change();
        });

        Schema::table('sales_purchases', function (Blueprint $table) {
            $table->uuid('id')->change();
        });

        Schema::table('sales_purchase_search_entries', function (Blueprint $table) {
            $table->uuid('id')->change();
        });

        Schema::table('vessel_charters', function (Blueprint $table) {
            $table->uuid('id')->change();
        });

        Schema::table('vessel_charter_search_entries', function (Blueprint $table) {
            $table->uuid('id')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('company', function (Blueprint $table) {
            //
        });
    }
};
