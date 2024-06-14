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
        if (Schema::hasTable('chats')) {
            Schema::dropIfExists('chats');
        }

        if (Schema::hasTable('chat_lists')) {
            Schema::dropIfExists('chat_lists');
        }

        if (Schema::hasTable('chat_rooms')) {
            Schema::dropIfExists('chat_rooms');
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
