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
        if (!Schema::hasColumn('users', 'dob')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('dob')->nullable();
                $table->string('address')->nullable();
                $table->string('phone_number')->nullable();
                $table->text('description')->nullable();
                $table->string('company_name')->nullable();
                $table->string('company_email')->nullable();
                $table->string('company_website')->nullable();
                $table->string('company_contacts')->nullable();
                $table->string('company_address')->nullable();
                $table->string('company_additional_contact_number')->nullable();
                $table->string('membership_type_id')->nullable();
                $table->string('subscription_type_id')->nullable();
                $table->string('business_type_ids')->nullable();
                $table->tinyInteger('is_online')->default(0);
                $table->tinyInteger('is_active')->default(1);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            //
        });
    }
};
