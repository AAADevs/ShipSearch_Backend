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
        Schema::create('company_requests', function (Blueprint $table) {
            $table->id();
            $table->string('company_id')->nullable();
            $table->string('company_admin_id')->nullable();
            $table->string('request_type')->nullable();
            $table->string('action_taken_by_id')->nullable();
            $table->string('action_taken_at')->nullable();
            $table->string('cancellation_reason')->nullable();
            $table->tinyInteger('status')->default(0);
            $table->timestamps();
        });

        if(!Schema::hasColumn('companies' , 'admin_id')){
            Schema::table('companies', function (Blueprint $table) {
                $table->string('admin_id')->nullable();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('company_requests');
    }
};
