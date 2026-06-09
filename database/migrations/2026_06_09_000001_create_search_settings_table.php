<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('search_settings', function (Blueprint $table) {
            $table->id();
            $table->tinyInteger('type')->unique();
            $table->json('settings');
            $table->timestamps();
        });

        DB::table('search_settings')->insert([
            [
                'type' => 1,
                'settings' => json_encode([
                    'search_limit' => 10,
                    'similar_operators' => [
                        'loading_region'    => 'AND',
                        'loading_country'   => 'OR',
                        'loading_port'      => 'OR',
                        'discharge_region'  => 'OR',
                        'discharge_country' => 'OR',
                        'discharge_port'    => 'OR',
                        'laycan_date'       => 'OR',
                    ],
                ]),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'type' => 2,
                'settings' => json_encode([
                    'search_limit' => 10,
                    'similar_operators' => [
                        'vessel_type'       => 'AND',
                        'loading_region'    => 'AND',
                        'loading_country'   => 'OR',
                        'loading_port'      => 'OR',
                        'discharge_region'  => 'OR',
                        'discharge_country' => 'OR',
                        'discharge_port'    => 'OR',
                        'laycan_date'       => 'OR',
                        'dwt'               => 'OR',
                    ],
                ]),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'type' => 3,
                'settings' => json_encode([
                    'search_limit' => 10,
                    'similar_operators' => [
                        'region'              => 'AND',
                        'country'             => 'OR',
                        'port'                => 'OR',
                        'dwt'                 => 'OR',
                        'date_available'      => 'OR',
                        'last_operation_date' => 'OR',
                        'light_weight'        => 'OR',
                    ],
                ]),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('search_settings');
    }
};
