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
        if (Schema::hasColumns('users', [
            'company_name',
            'company_email',
            'company_website',
            'company_contacts',
            'company_address',
            'company_additional_contact_number'
        ])) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('company_name');
                $table->dropColumn('company_email');
                $table->dropColumn('company_website');
                $table->dropColumn('company_contacts');
                $table->dropColumn('company_address');
                $table->dropColumn('company_additional_contact_number');
            });
        }

        if (!Schema::hasColumn('users', 'company_id')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('company_id')->nullable();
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
