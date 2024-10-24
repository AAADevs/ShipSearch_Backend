<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NotificationTypesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('notification_types')->truncate();
        DB::table('notification_types')->insert([
            [
                'id' => 1,
                'type' => 'System',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'id' => 2,
                'type' => 'Cargo',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'id' => 3,
                'type' => 'Charter',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'id' => 4,
                'type' => 'Vessel For Sale',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'id' => 5,
                'type' => 'Company',
                'created_at' => now(),
                'updated_at' => now()
            ],
        ]);
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
}
