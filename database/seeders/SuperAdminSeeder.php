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
            'name' => 'Super Administrator',
            'email' => 'admin@soilsense.com',
            'password' => Hash::make('SoilSense2025!'),
            'role' => 'super_admin',
            'status' => 'active',
            'company_id' => null, // Super admin doesn't belong to any company
        ]);

        $this->command->info('Super admin created successfully!');
        $this->command->info('Email: admin@soilsense.com');
        $this->command->info('Password: SoilSense2025!');
    }
}
