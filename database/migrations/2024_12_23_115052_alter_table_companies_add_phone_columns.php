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
        if (!Schema::hasColumns('companies', [
            'country_code',
            'dial_code',
            'phone_format',
            'phone_country_name',
        ])) {
            Schema::table('companies', function (Blueprint $table) {
                $table->string('country_code')->nullable();
                $table->string('dial_code')->nullable();
                $table->string('phone_format')->nullable();
                $table->string('phone_country_name')->nullable();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            //
        });
    }
};
