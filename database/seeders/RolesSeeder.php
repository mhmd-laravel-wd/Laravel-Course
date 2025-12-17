<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = config('role_permissions.roles');
        foreach ($roles as $role) {
            $role = Role::updateOrCreate(
                [
                    'name' => $role['name']
                ],
                [
                    'name_ar' => $role['name_ar'],
                    'name_en' => $role['name_en'],
                    'can_delete' => $role['can_delete'],
                    'guard_name' => 'web'
                ]
            );
            if (in_array($role->name, ['super_admin','user'])) {
                $permissions = config('role_permissions.' . $role->name);
                $role->givePermissionTo($permissions);
            }
        }

        $this->command->info('Roles Seeder Done');
    }
}
