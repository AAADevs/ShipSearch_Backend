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
        if (!Schema::hasColumn('users', 'last_name')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('last_name')->nullable();
            });
        }

        if (!Schema::hasColumns('users', [
            'job_title',
            'instagram_link',
            'facebook_link',
            'linkedin_link',
            'twitter_link',
        ])) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('job_title')->nullable();
                $table->string('instagram_link')->nullable();
                $table->string('facebook_link')->nullable();
                $table->string('linkedin_link')->nullable();
                $table->string('twitter_link')->nullable();
            });
        }

        if (Schema::hasColumns('users', [
            'address',
            'phone_number',
        ])) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('address');
                $table->dropColumn('phone_number');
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
