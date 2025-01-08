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
        if (!Schema::hasColumn('cargos', 'company_id')) {
            Schema::table('cargos', function (Blueprint $table) {
                $table->string('company_id')->nullable();
            });
        }

        if (!Schema::hasColumn('vessel_charters', 'company_id')) {
            Schema::table('vessel_charters', function (Blueprint $table) {
                $table->text('company_id')->nullable();
            });
        }

        if (!Schema::hasColumn('sales_purchases', 'company_id')) {
            Schema::table('sales_purchases', function (Blueprint $table) {
                $table->string('company_id')->nullable();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cargos', function (Blueprint $table) {
            //
        });
    }
};
