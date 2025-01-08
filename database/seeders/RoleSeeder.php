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
        if ($this->command->confirm('Confirmation?')) {
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');
            DB::table('role_user')->truncate();
            DB::table('roles')->truncate();
            $role_names = [
                'beginner_role',
                'intermediate_role',
                'advance_role',
                'professional_role',
                'expert_role',
            ];
            $roles = [];
            $created_at = now();
            $updated_at = $created_at;
            foreach ($role_names as $name) {
                $roles[] = [
                    'id' => Str::uuid(),
                    'name' => $name,
                    'created_at' => $created_at,
                    'updated_at' => $updated_at,
                ];
            }
            DB::table('roles')->insert($roles);
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }
    }
}
