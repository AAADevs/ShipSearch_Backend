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
        if(Schema::hasColumns('chats' , [
            'sender_id',
            'receiver_id',
        ])){
            Schema::table('chats', function (Blueprint $table) {
                $table->string('sender_id')->nullable()->change();
                $table->string('receiver_id')->nullable()->change();
            });
        }

        if(Schema::hasColumns('chat_messages' , [
            'sender_id',
            'receiver_id',
        ])){
            Schema::table('chat_messages', function (Blueprint $table) {
                $table->string('sender_id')->nullable()->change();
                $table->string('receiver_id')->nullable()->change();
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
