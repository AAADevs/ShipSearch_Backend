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
        if ($this->command->confirm('Confirmation?')) {
            DB::beginTransaction();
            $permissions_all = Permission::all();

            if ($permissions_all->isNotEmpty()) {
                $currentTimestamp = now();
                $syncData = [];

                foreach ($permissions_all as $permission) {
                    $syncData[$permission->id] = [
                        'created_at' => $currentTimestamp,
                        'updated_at' => $currentTimestamp,
                    ];
                }

                foreach (Role::all() as $role) {
                    $role->permissions()->sync($syncData);
                }
            }

            DB::commit();
        }
    }
}
