<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RegionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('regions')->truncate();
        DB::table('regions')->insert([
            array('id' => '1', 'name' => 'Africa West', 'status' => '1', 'created_at' => now(), 'updated_at' => now()),
            array('id' => '2', 'name' => 'Arabian Sea', 'status' => '1', 'created_at' => now(), 'updated_at' => now()),
            array('id' => '3', 'name' => 'Atlantic Gibraltar', 'status' => '1', 'created_at' => now(), 'updated_at' => now()),
            array('id' => '4', 'name' => 'Baltic Sea', 'status' => '1', 'created_at' => now(), 'updated_at' => now()),
            array('id' => '5', 'name' => 'Bay of Bengal/Malacca Strait', 'status' => '1', 'created_at' => now(), 'updated_at' => now()),
            array('id' => '6', 'name' => 'Black Sea', 'status' => '1', 'created_at' => now(), 'updated_at' => now()),
            array('id' => '7', 'name' => 'East Mediterranean', 'status' => '1', 'created_at' => now(), 'updated_at' => now()),
            array('id' => '8', 'name' => 'Bearing Sea', 'status' => '1', 'created_at' => now(), 'updated_at' => now()),
            array('id' => '9', 'name' => 'Africa East', 'status' => '1', 'created_at' => now(), 'updated_at' => now()),
            array('id' => '10', 'name' => 'Australia North', 'status' => '1', 'created_at' => now(), 'updated_at' => now()),
            array('id' => '11', 'name' => 'Australia South', 'status' => '1', 'created_at' => now(), 'updated_at' => now()),
            array('id' => '12', 'name' => 'Australia West', 'status' => '1', 'created_at' => now(), 'updated_at' => now()),
            array('id' => '13', 'name' => 'Micronesia', 'status' => '1', 'created_at' => now(), 'updated_at' => now()),
            array('id' => '14', 'name' => 'New Zealand', 'status' => '1', 'created_at' => now(), 'updated_at' => now()),
            array('id' => '15', 'name' => 'Sea Japan', 'status' => '1', 'created_at' => now(), 'updated_at' => now()),
            array('id' => '16', 'name' => 'South American East Coast', 'status' => '1', 'created_at' => now(), 'updated_at' => now()),
            array('id' => '17', 'name' => 'South Atlantic Africa South', 'status' => '1', 'created_at' => now(), 'updated_at' => now()),
            array('id' => '18', 'name' => 'US East Coast', 'status' => '1', 'created_at' => now(), 'updated_at' => now()),
            array('id' => '19', 'name' => 'US West Coast', 'status' => '1', 'created_at' => now(), 'updated_at' => now()),
            array('id' => '20', 'name' => 'North East Atlantic', 'status' => '1', 'created_at' => now(), 'updated_at' => now()),
            array('id' => '21', 'name' => 'The Guianas', 'status' => '1', 'created_at' => now(), 'updated_at' => now()),
            array('id' => '22', 'name' => 'South Pacific Ocean', 'status' => '1', 'created_at' => now(), 'updated_at' => now()),
            array('id' => '23', 'name' => 'Indonesia West', 'status' => '1', 'created_at' => now(), 'updated_at' => now()),
            array('id' => '24', 'name' => 'Caribbean Sea', 'status' => '1', 'created_at' => now(), 'updated_at' => now()),
            array('id' => '25', 'name' => 'Central American West Coast', 'status' => '1', 'created_at' => now(), 'updated_at' => now()),
            array('id' => '26', 'name' => 'Australia East', 'status' => '1', 'created_at' => now(), 'updated_at' => now()),
            array('id' => '27', 'name' => 'Gulf of Mexico', 'status' => '1', 'created_at' => now(), 'updated_at' => now()),
            array('id' => '28', 'name' => 'Aegean Sea', 'status' => '1', 'created_at' => now(), 'updated_at' => now()),
            array('id' => '29', 'name' => 'Sea of Marmara', 'status' => '1', 'created_at' => now(), 'updated_at' => now()),
            array('id' => '30', 'name' => 'Northern China Sea', 'status' => '1', 'created_at' => now(), 'updated_at' => now()),
            array('id' => '31', 'name' => 'English Channel', 'status' => '1', 'created_at' => now(), 'updated_at' => now()),
            array('id' => '32', 'name' => 'Adriatic Sea', 'status' => '1', 'created_at' => now(), 'updated_at' => now()),
            array('id' => '33', 'name' => 'Bay of Biscay', 'status' => '1', 'created_at' => now(), 'updated_at' => now()),
            array('id' => '34', 'name' => 'Eastern China Sea', 'status' => '1', 'created_at' => now(), 'updated_at' => now()),
            array('id' => '35', 'name' => 'Singapore Strait', 'status' => '1', 'created_at' => now(), 'updated_at' => now()),
            array('id' => '37', 'name' => 'Gulf of St. Lawrence', 'status' => '1', 'created_at' => now(), 'updated_at' => now()),
            array('id' => '38', 'name' => 'Gulf of Aden', 'status' => '1', 'created_at' => now(), 'updated_at' => now()),
            array('id' => '39', 'name' => 'Sea of Okhotsk', 'status' => '1', 'created_at' => now(), 'updated_at' => now()),
            array('id' => '40', 'name' => 'Gulf of Alaska', 'status' => '1', 'created_at' => now(), 'updated_at' => now()),
            array('id' => '41', 'name' => 'The Coastal Waters of Southeast Alaska and British Columbia', 'status' => '1', 'created_at' => now(), 'updated_at' => now()),
            array('id' => '42', 'name' => 'Norwegian Sea', 'status' => '1', 'created_at' => now(), 'updated_at' => now()),
            array('id' => '43', 'name' => 'Barentsz Sea', 'status' => '1', 'created_at' => now(), 'updated_at' => now()),
            array('id' => '44', 'name' => 'Greenland Sea', 'status' => '1', 'created_at' => now(), 'updated_at' => now()),
            array('id' => '45', 'name' => 'Labrador Sea', 'status' => '1', 'created_at' => now(), 'updated_at' => now()),
            array('id' => '46', 'name' => 'Baffin Bay', 'status' => '1', 'created_at' => now(), 'updated_at' => now()),
            array('id' => '47', 'name' => 'White Sea', 'status' => '1', 'created_at' => now(), 'updated_at' => now()),
            array('id' => '49', 'name' => 'Lincoln Sea', 'status' => '1', 'created_at' => now(), 'updated_at' => now()),
            array('id' => '50', 'name' => 'Hudson Bay', 'status' => '1', 'created_at' => now(), 'updated_at' => now()),
            array('id' => '51', 'name' => 'Irish Sea', 'status' => '1', 'created_at' => now(), 'updated_at' => now()),
            array('id' => '52', 'name' => 'Java Sea', 'status' => '1', 'created_at' => now(), 'updated_at' => now()),
            array('id' => '53', 'name' => 'North Sea', 'status' => '1', 'created_at' => now(), 'updated_at' => now()),
            array('id' => '54', 'name' => 'North Western Passage', 'status' => '1', 'created_at' => now(), 'updated_at' => now()),
            array('id' => '55', 'name' => 'Persian Gulf', 'status' => '1', 'created_at' => now(), 'updated_at' => now()),
            array('id' => '56', 'name' => 'Philippine Sea', 'status' => '1', 'created_at' => now(), 'updated_at' => now()),
            array('id' => '57', 'name' => 'Red Sea', 'status' => '1', 'created_at' => now(), 'updated_at' => now()),
            array('id' => '58', 'name' => 'South China Sea', 'status' => '1', 'created_at' => now(), 'updated_at' => now()),
            array('id' => '59', 'name' => 'West Mediterranean', 'status' => '1', 'created_at' => now(), 'updated_at' => now()),
            array('id' => '60', 'name' => 'Great Lakes', 'status' => '1', 'created_at' => now(), 'updated_at' => now()),
            array('id' => '61', 'name' => 'Caspian Sea', 'status' => '1', 'created_at' => now(), 'updated_at' => now())
        ]);
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
}
