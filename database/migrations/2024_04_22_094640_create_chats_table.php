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
        if (!Schema::hasTable('chats')) {
            Schema::create('chats', function (Blueprint $table) {
                $table->id();
                $table->string('uuid')->nullable();
                $table->string('sender_id')->nullable();
                $table->string('receiver_id')->nullable();
                $table->tinyInteger('status')->default(1);
                $table->tinyInteger('active')->default(0);
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (!Schema::hasTable('chat_messages')) {
            Schema::create('chat_messages', function (Blueprint $table) {
                $table->id();
                $table->string('uuid')->nullable();
                $table->string('chat_id')->nullable();
                $table->string('sender_id')->nullable();
                $table->string('receiver_id')->nullable();
                $table->text('message')->nullable();
                $table->string('reply_id')->nullable();
                $table->dateTime('sent_at')->useCurrent()->nullable();
                $table->dateTime('delivered_at')->nullable();
                $table->dateTime('seen_at')->nullable();
                $table->timestamps();
                $table->softDeletes();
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
