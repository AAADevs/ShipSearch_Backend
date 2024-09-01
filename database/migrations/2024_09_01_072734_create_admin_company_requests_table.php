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
        Schema::create('admin_company_requests', function (Blueprint $table) {
            $table->id();
            $table->string('company_id')->nullable();
            $table->string('requestee_id')->nullable();
            $table->integer('request_type_id')->nullable();
            $table->integer('request_status_id')->nullable();
            $table->text('request_data')->nullable();
            $table->string('approved_by_id')->nullable();
            $table->string('approved_at')->nullable();
            $table->string('rejection_reason')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('admin_company_requests');
    }
};
