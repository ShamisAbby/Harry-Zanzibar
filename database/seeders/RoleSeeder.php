<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Roles requested by the project brief.
     *
     * Note: Filament/Filament Shield have been removed from this project.
     * super_admin is not a Gate::before bypass - it only works because
     * every permission that exists in the DB gets synced to it below. Any
     * permissions created later (e.g. by admin controllers/policies) need
     * to be synced to super_admin again for it to see them.
     */
    public function run(): void
    {
        foreach ([
            'super_admin',
            'admin',
            'editor',
            'content_manager',
            'seo_manager',
        ] as $role) {
            Role::firstOrCreate(['name' => $role, 'guard_name' => 'web']);
        }

        $superAdmin = Role::where('name', 'super_admin')->first();
        $allPermissions = Permission::where('guard_name', 'web')->pluck('name');

        if ($superAdmin && $allPermissions->isNotEmpty()) {
            $superAdmin->syncPermissions($allPermissions);
        }
    }
}
