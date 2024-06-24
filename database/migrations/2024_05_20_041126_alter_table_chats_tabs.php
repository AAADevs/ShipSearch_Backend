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
        if(!Schema::hasColumn('chats','deleted_for'))
        {
            Schema::table('chats', function (Blueprint $table) {
                $table->string('deleted_for')->nullable();
            });
        }

        if(!Schema::hasColumn('chat_tabs','deleted_for'))
        {
            Schema::table('chat_tabs', function (Blueprint $table) {
                $table->string('deleted_for')->nullable();
            });
        }

        if(!Schema::hasColumn('chat_messages','deleted_for'))
        {
            Schema::table('chat_messages', function (Blueprint $table) {
                $table->string('deleted_for')->nullable();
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
