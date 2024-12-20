<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ResetPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if ($this->command->confirm('Do you want to reset permissions and roles? This will overwrite existing data.')) {
            $this->call([
                RoleSeeder::class,
                PermissionSeeder::class,
                PermissionRoleSeeder::class,
            ]);
        }
    }
}
