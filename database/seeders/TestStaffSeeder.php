<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Company;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class TestStaffSeeder extends Seeder
{
    public function run(): void
    {
        // Create a test company
        $company = Company::create([
            'name' => 'Test Farm Company',
            'email' => 'contact@testfarm.com',
            'phone' => '+1234567890',
            'address' => '123 Farm Road, Agricultural District',
            'status' => 'active',
        ]);

        // Create a staff user
        $staff = User::create([
            'name' => 'Test Staff Member',
            'email' => 'staff@soilsense.com',
            'password' => Hash::make('password'),
            'role' => 'staff',
            'company_id' => $company->id,
            'status' => 'active',
        ]);

        $this->command->info('Test staff user created successfully!');
        $this->command->info('Email: staff@soilsense.com');
        $this->command->info('Password: password');
        $this->command->info('Company: Test Farm Company');
    }
}
