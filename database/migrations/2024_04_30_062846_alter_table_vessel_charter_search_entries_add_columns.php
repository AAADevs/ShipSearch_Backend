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
        if (!Schema::hasColumns('vessel_charter_search_entries', [
            'loading_region_ids',
            'loading_country_ids',
            'loading_ports_ids',
        ]) && Schema::hasColumns('vessel_charter_search_entries', [
            'region_ids',
            'country_ids',
            'ports_ids',
        ])) {
            Schema::table('vessel_charter_search_entries', function (Blueprint $table) {
                $table->renameColumn('region_ids', 'loading_region_ids');
                $table->renameColumn('country_ids', 'loading_country_ids');
                $table->renameColumn('ports_ids', 'loading_ports_ids');
            });
        }

        if (!Schema::hasColumns('vessel_charter_search_entries', [
            'discharge_region_ids',
            'discharge_country_ids',
            'discharge_ports_ids',
        ])) {
            Schema::table('vessel_charter_search_entries', function (Blueprint $table) {
                $table->string('discharge_region_ids')->nullable();
                $table->string('discharge_country_ids')->nullable();
                $table->string('discharge_ports_ids')->nullable();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vessel_charter_search_entries', function (Blueprint $table) {
            //
        });
    }
};
