<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CountrySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('countries')->truncate();
        DB::table('countries')->insert([
            // 1 break
                [
                    'id' => 1,
                    'CID' => 101,
                    'region_id' => 1,
                    'name' => "Comoros",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 2,
                    'CID' => 102,
                    'region_id' => 1,
                    'name' => "Djibouti",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 3,
                    'CID' => 103,
                    'region_id' => 1,
                    'name' => "Eritrea",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 4,
                    'CID' => 104,
                    'region_id' => 1,
                    'name' => "Kenya",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 5,
                    'CID' => 105,
                    'region_id' => 1,
                    'name' => "Seychelles",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 6,
                    'CID' => 106,
                    'region_id' => 1,
                    'name' => "Somalia",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 7,
                    'CID' => 107,
                    'region_id' => 1,
                    'name' => "Sudan",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 8,
                    'CID' => 108,
                    'region_id' => 1,
                    'name' => "Tanzania",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
            // 2 break
                [
                    'id' => 9,
                    'CID' => 109,
                    'region_id' => 2,
                    'name' => "Algeria",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 10,
                    'CID' => 110,
                    'region_id' => 2,
                    'name' => "Egypt",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 11,
                    'CID' => 111,
                    'region_id' => 2,
                    'name' => "Libya",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 12,
                    'CID' => 112,
                    'region_id' => 2,
                    'name' => "Morocco",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 13,
                    'CID' => 113,
                    'region_id' => 2,
                    'name' => "Tunisia",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
            // 3 break
                [
                    'id' => 14,
                    'CID' => 114,
                    'region_id' => 3,
                    'name' => "Angola",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 15,
                    'CID' => 115,
                    'region_id' => 3,
                    'name' => "Congo, Democratic Republic",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 16,
                    'CID' => 116,
                    'region_id' => 3,
                    'name' => "Madagascar",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 17,
                    'CID' => 117,
                    'region_id' => 3,
                    'name' => "Mauritius",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 18,
                    'CID' => 118,
                    'region_id' => 3,
                    'name' => "Mozambique",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 19,
                    'CID' => 119,
                    'region_id' => 3,
                    'name' => "Namibia",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 20,
                    'CID' => 120,
                    'region_id' => 3,
                    'name' => "Reunion",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 21,
                    'CID' => 121,
                    'region_id' => 3,
                    'name' => "South Africa",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 22,
                    'CID' => 122,
                    'region_id' => 3,
                    'name' => "St. Helena",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
            // 4 break
                [
                    'id' => 23,
                    'CID' => 123,
                    'region_id' => 4,
                    'name' => "Benin",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 24,
                    'CID' => 124,
                    'region_id' => 4,
                    'name' => "Cameroon",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 25,
                    'CID' => 125,
                    'region_id' => 4,
                    'name' => "Cape Verde",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 26,
                    'CID' => 126,
                    'region_id' => 4,
                    'name' => "Central African Republic",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 27,
                    'CID' => 127,
                    'region_id' => 4,
                    'name' => "Congo, Republic of",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 28,
                    'CID' => 128,
                    'region_id' => 4,
                    'name' => "Cote D'Ivoire",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 29,
                    'CID' => 129,
                    'region_id' => 4,
                    'name' => "Equatorial Guinea",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 30,
                    'CID' => 130,
                    'region_id' => 4,
                    'name' => "Gabon",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 31,
                    'CID' => 131,
                    'region_id' => 4,
                    'name' => "Gambia",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 32,
                    'CID' => 132,
                    'region_id' => 4,
                    'name' => "Ghana",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 33,
                    'CID' => 133,
                    'region_id' => 4,
                    'name' => "Guinea",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 34,
                    'CID' => 134,
                    'region_id' => 4,
                    'name' => "Guinea-Bissau",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 35,
                    'CID' => 135,
                    'region_id' => 4,
                    'name' => "Liberia",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 36,
                    'CID' => 136,
                    'region_id' => 4,
                    'name' => "Mauritania",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 37,
                    'CID' => 137,
                    'region_id' => 4,
                    'name' => "Niger",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 38,
                    'CID' => 138,
                    'region_id' => 4,
                    'name' => "Nigeria",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 39,
                    'CID' => 139,
                    'region_id' => 4,
                    'name' => "Sao Tome and Principe",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 40,
                    'CID' => 140,
                    'region_id' => 4,
                    'name' => "Senegal",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 41,
                    'CID' => 141,
                    'region_id' => 4,
                    'name' => "Sierra Leone",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 42,
                    'CID' => 142,
                    'region_id' => 4,
                    'name' => "Togo",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
            // 5 break
                [
                    'id' => 43,
                    'CID' => 143,
                    'region_id' => 5,
                    'name' => "Belize",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 44,
                    'CID' => 144,
                    'region_id' => 5,
                    'name' => "Costa Rica",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 45,
                    'CID' => 145,
                    'region_id' => 5,
                    'name' => "El Salvador",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 46,
                    'CID' => 146,
                    'region_id' => 5,
                    'name' => "Guatemala",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 47,
                    'CID' => 147,
                    'region_id' => 5,
                    'name' => "Honduras",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 48,
                    'CID' => 148,
                    'region_id' => 5,
                    'name' => "Mexico",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 49,
                    'CID' => 149,
                    'region_id' => 5,
                    'name' => "Nicaragua",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 50,
                    'CID' => 150,
                    'region_id' => 5,
                    'name' => "Panama",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
            // 6 break
                [
                    'id' => 51,
                    'CID' => 151,
                    'region_id' => 6,
                    'name' => "Canada",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 52,
                    'CID' => 152,
                    'region_id' => 6,
                    'name' => "Greenland",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 53,
                    'CID' => 153,
                    'region_id' => 6,
                    'name' => "St. Pierre and Miquelon",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 54,
                    'CID' => 154,
                    'region_id' => 6,
                    'name' => "United States",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
            // 7 break
                [
                    'id' => 55,
                    'CID' => 155,
                    'region_id' => 7,
                    'name' => "Argentina",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 56,
                    'CID' => 156,
                    'region_id' => 7,
                    'name' => "Bolivia",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 57,
                    'CID' => 157,
                    'region_id' => 7,
                    'name' => "Brazil",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 58,
                    'CID' => 158,
                    'region_id' => 7,
                    'name' => "Chile",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 59,
                    'CID' => 159,
                    'region_id' => 7,
                    'name' => "Colombia",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 60,
                    'CID' => 160,
                    'region_id' => 7,
                    'name' => "Ecuador",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 61,
                    'CID' => 161,
                    'region_id' => 7,
                    'name' => "Falkland Islands (Malvinas)",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 62,
                    'CID' => 162,
                    'region_id' => 7,
                    'name' => "French Guiana",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 63,
                    'CID' => 163,
                    'region_id' => 7,
                    'name' => "Guyana",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 64,
                    'CID' => 164,
                    'region_id' => 7,
                    'name' => "Paraguay",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 65,
                    'CID' => 165,
                    'region_id' => 7,
                    'name' => "Peru",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 66,
                    'CID' => 166,
                    'region_id' => 7,
                    'name' => "South Sandwich Island",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 67,
                    'CID' => 167,
                    'region_id' => 7,
                    'name' => "Suriname",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 68,
                    'CID' => 168,
                    'region_id' => 7,
                    'name' => "Uruguay",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 69,
                    'CID' => 169,
                    'region_id' => 7,
                    'name' => "Venezuela",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 70,
                    'CID' => 170,
                    'region_id' => 7,
                    'name' => "China",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 71,
                    'CID' => 171,
                    'region_id' => 7,
                    'name' => "Hong Kong",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 72,
                    'CID' => 172,
                    'region_id' => 7,
                    'name' => "Japan",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 73,
                    'CID' => 173,
                    'region_id' => 7,
                    'name' => "North Korea",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
            // 8 break
                [
                    'id' => 74,
                    'CID' => 174,
                    'region_id' => 8,
                    'name' => "South Korea",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 75,
                    'CID' => 175,
                    'region_id' => 8,
                    'name' => "Macau",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 76,
                    'CID' => 176,
                    'region_id' => 8,
                    'name' => "Taiwan",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 77,
                    'CID' => 177,
                    'region_id' => 8,
                    'name' => "Brunei Darussalam",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 78,
                    'CID' => 178,
                    'region_id' => 8,
                    'name' => "Cambodia",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
            // 9 break
                [
                    'id' => 79,
                    'CID' => 179,
                    'region_id' => 9,
                    'name' => "Christmas Island",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 80,
                    'CID' => 180,
                    'region_id' => 9,
                    'name' => "Indonesia",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 81,
                    'CID' => 181,
                    'region_id' => 9,
                    'name' => "Malaysia",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 82,
                    'CID' => 182,
                    'region_id' => 9,
                    'name' => "Philippines",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 83,
                    'CID' => 183,
                    'region_id' => 9,
                    'name' => "Singapore",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 84,
                    'CID' => 184,
                    'region_id' => 9,
                    'name' => "Thailand",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 85,
                    'CID' => 185,
                    'region_id' => 9,
                    'name' => "Timor-Leste",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 86,
                    'CID' => 186,
                    'region_id' => 9,
                    'name' => "Vietnam",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
            // 10 break
                [
                    'id' => 87,
                    'CID' => 187,
                    'region_id' => 10,
                    'name' => "Bangladesh",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 88,
                    'CID' => 188,
                    'region_id' => 10,
                    'name' => "India",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 89,
                    'CID' => 189,
                    'region_id' => 10,
                    'name' => "Maldives",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 90,
                    'CID' => 190,
                    'region_id' => 10,
                    'name' => "Myanmar",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 91,
                    'CID' => 191,
                    'region_id' => 10,
                    'name' => "Pakistan",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 92,
                    'CID' => 192,
                    'region_id' => 10,
                    'name' => "Sri Lanka",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
            // 11 break
                [
                    'id' => 93,
                    'CID' => 193,
                    'region_id' => 11,
                    'name' => "Azerbaijan",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 94,
                    'CID' => 194,
                    'region_id' => 11,
                    'name' => "Bahrain",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 95,
                    'CID' => 195,
                    'region_id' => 11,
                    'name' => "Cyprus",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 96,
                    'CID' => 196,
                    'region_id' => 11,
                    'name' => "Georgia",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 97,
                    'CID' => 197,
                    'region_id' => 11,
                    'name' => "Iran",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 98,
                    'CID' => 198,
                    'region_id' => 11,
                    'name' => "Iraq",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 99,
                    'CID' => 199,
                    'region_id' => 11,
                    'name' => "Israel",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 100,
                    'CID' => 200,
                    'region_id' => 11,
                    'name' => "Jordan",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 101,
                    'CID' => 201,
                    'region_id' => 11,
                    'name' => "Kazakhstan",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 102,
                    'CID' => 202,
                    'region_id' => 11,
                    'name' => "Kuwait",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 103,
                    'CID' => 203,
                    'region_id' => 11,
                    'name' => "Lebanon",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 104,
                    'CID' => 204,
                    'region_id' => 11,
                    'name' => "Oman",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 105,
                    'CID' => 205,
                    'region_id' => 11,
                    'name' => "Qatar",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 106,
                    'CID' => 206,
                    'region_id' => 11,
                    'name' => "Saudi Arabia",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 107,
                    'CID' => 207,
                    'region_id' => 11,
                    'name' => "Syria",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 108,
                    'CID' => 208,
                    'region_id' => 11,
                    'name' => "Turkey",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 109,
                    'CID' => 209,
                    'region_id' => 11,
                    'name' => "Turkmenistan",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 110,
                    'CID' => 210,
                    'region_id' => 11,
                    'name' => "United Arab Emirates",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 111,
                    'CID' => 211,
                    'region_id' => 11,
                    'name' => "Yemen",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
            // 12 break
                [
                    'id' => 112,
                    'CID' => 212,
                    'region_id' => 12,
                    'name' => "Anguilla",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 113,
                    'CID' => 213,
                    'region_id' => 12,
                    'name' => "Antigua and Barbuda",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 114,
                    'CID' => 214,
                    'region_id' => 12,
                    'name' => "Aruba",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 115,
                    'CID' => 215,
                    'region_id' => 12,
                    'name' => "Bahamas",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 116,
                    'CID' => 216,
                    'region_id' => 12,
                    'name' => "Barbados",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 117,
                    'CID' => 217,
                    'region_id' => 12,
                    'name' => "Bermuda",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 118,
                    'CID' => 218,
                    'region_id' => 12,
                    'name' => "Cayman Islands",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 119,
                    'CID' => 219,
                    'region_id' => 12,
                    'name' => "Cuba",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 120,
                    'CID' => 220,
                    'region_id' => 12,
                    'name' => "Dominica",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 121,
                    'CID' => 221,
                    'region_id' => 12,
                    'name' => "Dominican Republic",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 122,
                    'CID' => 222,
                    'region_id' => 12,
                    'name' => "Grenada",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 123,
                    'CID' => 223,
                    'region_id' => 12,
                    'name' => "Guadeloupe Country",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 124,
                    'CID' => 224,
                    'region_id' => 12,
                    'name' => "Haiti",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 125,
                    'CID' => 225,
                    'region_id' => 12,
                    'name' => "Jamaica",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 126,
                    'CID' => 226,
                    'region_id' => 12,
                    'name' => "Martinique",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 127,
                    'CID' => 227,
                    'region_id' => 12,
                    'name' => "Montserrat",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 128,
                    'CID' => 228,
                    'region_id' => 12,
                    'name' => "Netherlands Antilles",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 129,
                    'CID' => 229,
                    'region_id' => 12,
                    'name' => "Puerto Rico",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 130,
                    'CID' => 230,
                    'region_id' => 12,
                    'name' => "Saint Kitts and Nevis",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 131,
                    'CID' => 231,
                    'region_id' => 12,
                    'name' => "Saint Lucia",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 132,
                    'CID' => 232,
                    'region_id' => 12,
                    'name' => "Saint Vincent and The Grenadines",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 133,
                    'CID' => 233,
                    'region_id' => 12,
                    'name' => "Trinidad and Tobago",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 134,
                    'CID' => 234,
                    'region_id' => 12,
                    'name' => "Turks and Caicos Islands",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 135,
                    'CID' => 235,
                    'region_id' => 12,
                    'name' => "Virgin Islands (British)",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 136,
                    'CID' => 236,
                    'region_id' => 12,
                    'name' => "Virgin Islands (U.S)",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
            // 13 break
                [
                    'id' => 137,
                    'CID' => 237,
                    'region_id' => 13,
                    'name' => "Belarus",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 138,
                    'CID' => 238,
                    'region_id' => 13,
                    'name' => "Bulgaria",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 139,
                    'CID' => 239,
                    'region_id' => 13,
                    'name' => "Czech Republic",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 140,
                    'CID' => 240,
                    'region_id' => 13,
                    'name' => "Hungary",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 141,
                    'CID' => 241,
                    'region_id' => 13,
                    'name' => "Poland",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 142,
                    'CID' => 242,
                    'region_id' => 13,
                    'name' => "Romania",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 143,
                    'CID' => 243,
                    'region_id' => 13,
                    'name' => "Russia",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 144,
                    'CID' => 244,
                    'region_id' => 13,
                    'name' => "Slovakia (Slovak Republic)",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 145,
                    'CID' => 245,
                    'region_id' => 13,
                    'name' => "Ukraine",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
            // 14 break
                [
                    'id' => 146,
                    'CID' => 246,
                    'region_id' => 14,
                    'name' => "Denmark",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 147,
                    'CID' => 247,
                    'region_id' => 14,
                    'name' => "Estonia",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 148,
                    'CID' => 248,
                    'region_id' => 14,
                    'name' => "Faroe Islands",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 149,
                    'CID' => 249,
                    'region_id' => 14,
                    'name' => "Finland",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 150,
                    'CID' => 250,
                    'region_id' => 14,
                    'name' => "Iceland",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 151,
                    'CID' => 251,
                    'region_id' => 14,
                    'name' => "Ireland",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 152,
                    'CID' => 252,
                    'region_id' => 14,
                    'name' => "Latvia",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 153,
                    'CID' => 253,
                    'region_id' => 14,
                    'name' => "Lithuania",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 154,
                    'CID' => 254,
                    'region_id' => 14,
                    'name' => "Norway",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 155,
                    'CID' => 255,
                    'region_id' => 14,
                    'name' => "Svalbard",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 156,
                    'CID' => 256,
                    'region_id' => 14,
                    'name' => "Sweden",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 157,
                    'CID' => 257,
                    'region_id' => 14,
                    'name' => "United Kingdom",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
            // 15 break
                [
                    'id' => 158,
                    'CID' => 258,
                    'region_id' => 15,
                    'name' => "Albania",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 159,
                    'CID' => 259,
                    'region_id' => 15,
                    'name' => "Croatia",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 160,
                    'CID' => 260,
                    'region_id' => 15,
                    'name' => "Gibraltar",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 161,
                    'CID' => 261,
                    'region_id' => 15,
                    'name' => "Greece",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 162,
                    'CID' => 262,
                    'region_id' => 15,
                    'name' => "Italy",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 163,
                    'CID' => 263,
                    'region_id' => 15,
                    'name' => "Malta",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 164,
                    'CID' => 264,
                    'region_id' => 15,
                    'name' => "Montenegro",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 165,
                    'CID' => 265,
                    'region_id' => 15,
                    'name' => "Portugal",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 166,
                    'CID' => 266,
                    'region_id' => 15,
                    'name' => "Serbia",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 167,
                    'CID' => 267,
                    'region_id' => 15,
                    'name' => "Slovenia",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 168,
                    'CID' => 268,
                    'region_id' => 15,
                    'name' => "Spain",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
            // 16 break
                [
                    'id' => 169,
                    'CID' => 269,
                    'region_id' => 16,
                    'name' => "Austria",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 170,
                    'CID' => 270,
                    'region_id' => 16,
                    'name' => "Belgium",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 171,
                    'CID' => 271,
                    'region_id' => 16,
                    'name' => "France",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 172,
                    'CID' => 272,
                    'region_id' => 16,
                    'name' => "Germany",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 173,
                    'CID' => 273,
                    'region_id' => 16,
                    'name' => "Monaco",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 174,
                    'CID' => 274,
                    'region_id' => 16,
                    'name' => "Netherlands",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 175,
                    'CID' => 275,
                    'region_id' => 16,
                    'name' => "Switzerland",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
            // 17 break
                [
                    'id' => 176,
                    'CID' => 276,
                    'region_id' => 17,
                    'name' => "Guam",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 177,
                    'CID' => 277,
                    'region_id' => 17,
                    'name' => "Kiribati",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 178,
                    'CID' => 278,
                    'region_id' => 17,
                    'name' => "Marshall Islands",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 179,
                    'CID' => 279,
                    'region_id' => 17,
                    'name' => "Federated States of Micronesia",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 180,
                    'CID' => 280,
                    'region_id' => 17,
                    'name' => "Nauru",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 181,
                    'CID' => 281,
                    'region_id' => 17,
                    'name' => "Northern Marina Islands",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 182,
                    'CID' => 282,
                    'region_id' => 17,
                    'name' => "United States Minor Outlying Islands",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
            // 18 break
                [
                    'id' => 183,
                    'CID' => 283,
                    'region_id' => 18,
                    'name' => "American Samoa",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 184,
                    'CID' => 284,
                    'region_id' => 18,
                    'name' => "Australia",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 185,
                    'CID' => 285,
                    'region_id' => 18,
                    'name' => "Cook Islands",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 186,
                    'CID' => 286,
                    'region_id' => 18,
                    'name' => "Fiji",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 187,
                    'CID' => 287,
                    'region_id' => 18,
                    'name' => "French Polynesia",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 188,
                    'CID' => 288,
                    'region_id' => 18,
                    'name' => "New Caledonia",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 189,
                    'CID' => 289,
                    'region_id' => 18,
                    'name' => "New Zealand",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 190,
                    'CID' => 290,
                    'region_id' => 18,
                    'name' => "Papua New Guinea",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 191,
                    'CID' => 291,
                    'region_id' => 18,
                    'name' => "Samoa",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 192,
                    'CID' => 292,
                    'region_id' => 18,
                    'name' => "Solomon Islands",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 193,
                    'CID' => 293,
                    'region_id' => 18,
                    'name' => "Tokelau",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 194,
                    'CID' => 294,
                    'region_id' => 18,
                    'name' => "Tonga",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 195,
                    'CID' => 295,
                    'region_id' => 18,
                    'name' => "Tuvalu",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],
                [
                    'id' => 196,
                    'CID' => 296,
                    'region_id' => 18,
                    'name' => "Vanuatu",
                    'status' => 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ],

        ]);
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
}
