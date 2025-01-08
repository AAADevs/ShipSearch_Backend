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
        if(!Schema::hasColumn('sales_purchases' , 'posted_by_id'))
        {
            Schema::table('sales_purchases', function (Blueprint $table) {
                $table->string('posted_by_id')->nullable();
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
