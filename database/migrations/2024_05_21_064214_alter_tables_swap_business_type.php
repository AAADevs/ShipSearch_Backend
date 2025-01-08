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
        Schema::dropIfExists('user_has_businesses');

        if(Schema::hasColumn('users' , 'business_type_ids'))
        {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('business_type_ids');
            });
        }

        if(!Schema::hasColumn('companies' , 'business_type_ids'))
        {
            Schema::table('companies', function (Blueprint $table) {
                $table->string('business_type_ids')->nullable();
            });
        }

        if(!Schema::hasTable('company_has_businesses'))
        {
            Schema::create('company_has_businesses', function (Blueprint $table) {
                $table->id();
                $table->string('company_id')->nullable();
                $table->string('business_type_id')->nullable();
                $table->timestamps();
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
