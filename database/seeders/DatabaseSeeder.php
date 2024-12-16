<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\UserCompanyRequestStatus;
use App\Models\UserCompanyRequestTypes;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // \App\Models\User::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
        $this->call([
            RegionSeeder::class,
            CountrySeeder::class,
            PortSeeder::class,
            CargoTypesSeeder::class,
            VesselTypeSeeder::class,
            CharterTypeSeeder::class,
            BusinessTypesSeeder::class,
            // MemberShipSeeder::class,
            // SubscriptionSeeder::class,
            CompanyVerificationStatusSeeder::class,
            ChatTypesSeeder::class,
            AdminCompanyRequestTypesSeeder::class,
            AdminCompanyRequestStatusSeeder::class,
            UserCompanyRequestTypesSeeder::class,
            UserCompanyRequestStatusSeeder::class,
            NotificationTypesSeeder::class,
            FavouriteEntryTypeSeeder::class,
        ]);
    }
}
