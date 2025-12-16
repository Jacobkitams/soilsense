<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleAndPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions
        $permissions = [
            'manage-companies',
            'manage-staff',
            'view-all-scans',
            'view-company-scans',
            'create-scans',
            'view-logs',
            'view-all-logs',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // Create roles and assign permissions
        $superAdmin = Role::create(['name' => 'Super Admin']);
        $superAdmin->givePermissionTo(Permission::all());

        $systemAdmin = Role::create(['name' => 'System Admin']);
        $systemAdmin->givePermissionTo([
            'manage-staff',
            'view-company-scans',
            'create-scans',
            'view-logs',
        ]);

        $staff = Role::create(['name' => 'Staff']);
        $staff->givePermissionTo([
            'create-scans',
            'view-company-scans',
        ]);
    }
}
