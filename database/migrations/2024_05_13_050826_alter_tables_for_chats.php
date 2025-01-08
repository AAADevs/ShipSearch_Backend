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
        Schema::dropIfExists('chats');
        Schema::dropIfExists('chat_messages');
        Schema::dropIfExists('user_has_chats');
        Schema::dropIfExists('chat_types');


        Schema::create('chats', function (Blueprint $table) {
            $table->id();
            $table->string('UUID')->nullable();
            $table->integer('sender_id')->nullable();
            $table->integer('receiver_id')->nullable();
            $table->timestamps();
        });

        Schema::create('chat_tabs', function (Blueprint $table) {
            $table->id();
            $table->string('UUID')->nullable();
            $table->string('chat_id')->nullable();
            $table->integer('tag_id')->nullable();
            $table->string('item_id')->nullable();
            $table->timestamps();
        });

        Schema::create('chat_messages', function (Blueprint $table) {
            $table->id();
            $table->string('UUID')->nullable();
            $table->string('tab_id')->nullable();
            $table->integer('sender_id')->nullable();
            $table->integer('receiver_id')->nullable();
            $table->string('reply_id')->nullable();
            $table->text('message')->nullable();
            $table->dateTime('sent_at')->nullable()->useCurrent();
            $table->dateTime('delivered_at')->nullable();
            $table->dateTime('seen_at')->nullable();
            $table->timestamps();
            $table->dateTime('deleted_at')->nullable();
        });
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
