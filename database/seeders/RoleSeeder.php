<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if ($this->command->confirm('Do you want to seed roles?')) {
            $role_names = [
                'beginner_role',
                'intermediate_role',
                'advance_role',
                'professional_role',
                'expert_role',
            ];

            $timestamp = now();
            $insertedCount = 0;

            foreach ($role_names as $name) {
                // Check if role already exists
                $exists = DB::table('roles')->where('name', $name)->exists();

                if (!$exists) {
                    DB::table('roles')->insert([
                        'id' => Str::uuid(),
                        'name' => $name,
                        'created_at' => $timestamp,
                        'updated_at' => $timestamp,
                    ]);
                    $insertedCount++;
                    $this->command->info("Role '{$name}' inserted.");
                } else {
                    $this->command->warn("Role '{$name}' already exists. Skipping.");
                }
            }

            if ($insertedCount > 0) {
                $this->command->info("Seeding completed. {$insertedCount} new roles added.");
            } else {
                $this->command->warn("No new roles added. All roles already exist.");
            }
        }
    }
}
