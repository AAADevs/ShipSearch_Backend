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
            'pending_verification',
            'verification_due_date',
            'document_links',
            'is_active',
            'verified_by',
            'verified_at'
        ])) {
            Schema::table('companies', function (Blueprint $table) {
                $table->tinyInteger('pending_verification')->default(1);
                $table->dateTime('verification_due_date')->nullable();
                $table->text('document_links')->nullable();
                $table->tinyInteger('is_active')->default(0);
                $table->string('verified_by')->nullable();
                $table->dateTime('verified_at')->nullable();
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
