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
        if (Schema::hasTable('countries')) {
            if (Schema::hasColumn('countries', 'CID')) {
                Schema::table('countries', function (Blueprint $table) {
                    $table->dropColumn('CID');
                });
            }
            if (Schema::hasColumn('countries', 'region_id')) {
                Schema::table('countries', function (Blueprint $table) {
                    $table->string('region_id')->change();
                });
            }
        }
        if (Schema::hasTable('ports')) {
            if (Schema::hasColumn('ports', 'PID')) {
                Schema::table('ports', function (Blueprint $table) {
                    $table->dropColumn('PID');
                });
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('regions', function (Blueprint $table) {
            //
        });
    }
};
