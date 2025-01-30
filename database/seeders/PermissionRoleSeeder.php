<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Throwable;

class PermissionRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if ($this->command->confirm('Do you want to seed role-permission relationships?')) {
            try {
                DB::beginTransaction();

                $permissions = Permission::all();
                $roles = Role::all();

                if ($permissions->isEmpty()) {
                    $this->command->warn("No permissions found. Skipping role-permission seeding.");
                    DB::rollBack();
                    return;
                }

                if ($roles->isEmpty()) {
                    $this->command->warn("No roles found. Skipping role-permission seeding.");
                    DB::rollBack();
                    return;
                }

                $currentTimestamp = now();
                $syncData = [];

                foreach ($permissions as $permission) {
                    $syncData[$permission->id] = [
                        'created_at' => $currentTimestamp,
                        'updated_at' => $currentTimestamp,
                    ];
                }

                foreach ($roles as $role) {
                    $role->permissions()->sync($syncData);
                    $this->command->info("Permissions synced for role: {$role->name}");
                }

                DB::commit();
                $this->command->info("All roles successfully assigned permissions.");
            } catch (Throwable $e) {
                DB::rollBack();
                $this->command->error("An error occurred: " . $e->getMessage());
            }
        }
    }
}
