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
        if (!Schema::hasColumn('chats', 'item_uuid')) {
            Schema::table('chats', function (Blueprint $table) {
                $table->string('item_uuid')->nullable()->after('id');
            });
        }

        if (!Schema::hasColumn('user_has_chats', 'item_uuid')) {
            Schema::table('user_has_chats', function (Blueprint $table) {
                $table->string('item_uuid')->nullable()->after('id');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('chats', function (Blueprint $table) {
            //
        });
    }
};
