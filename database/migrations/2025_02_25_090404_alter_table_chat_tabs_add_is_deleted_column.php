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
        if (!Schema::hasColumn('chat_tabs', 'is_deleted')) {
            Schema::table('chat_tabs', function (Blueprint $table) {
                $table->tinyInteger('is_deleted')->default(0)->after('item_id');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('chat_tabs', function (Blueprint $table) {
            //
        });
    }
};
