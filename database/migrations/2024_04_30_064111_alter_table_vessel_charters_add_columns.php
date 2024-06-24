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
        if (!Schema::hasColumns('vessel_charters', [
            'loading_region_ids',
            'loading_country_ids',
            'loading_ports_ids',
        ]) && Schema::hasColumns('vessel_charters', [
            'region_id',
            'country_id',
            'port_id',
        ])) {
            Schema::table('vessel_charters', function (Blueprint $table) {
                $table->renameColumn('region_id', 'loading_region_ids');
                $table->renameColumn('country_id', 'loading_country_ids');
                $table->renameColumn('port_id', 'loading_ports_ids');
            });
        }

        if (!Schema::hasColumns('vessel_charters', [
            'discharge_region_ids',
            'discharge_country_ids',
            'discharge_ports_ids',
        ])) {
            Schema::table('vessel_charters', function (Blueprint $table) {
                $table->text('discharge_region_ids')->nullable();
                $table->text('discharge_country_ids')->nullable();
                $table->text('discharge_ports_ids')->nullable();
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
