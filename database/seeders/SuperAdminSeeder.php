<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $superAdmin = User::create([
            'name' => 'Super Admin',
            'email' => 'superadmin@soilsense.com',
            'password' => Hash::make('password'),
            'role' => 'super_admin',
            'status' => 'active',
            'company_id' => null, // Super admin doesn't belong to any company
        ]);

        // Assign Super Admin role
        $superAdmin->assignRole('Super Admin');
    }
}
