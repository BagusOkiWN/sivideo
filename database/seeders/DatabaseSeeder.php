<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Roles
        $adminRole = Role::create([
            'name' => 'admin',
        ]);

        $customerRole = Role::create([
            'name' => 'customer',
        ]);

        // Admin User
        User::create([
            'name' => 'Admin',
            'email' => 'admin@sivideo.test',
            'password' => Hash::make('admin#1234'),
            'role_id' => $adminRole->role_id,
            'is_active' => true,
        ]);

        // Customer User
        User::create([
            'name' => 'Customer',
            'email' => 'customer@sivideo.test',
            'password' => Hash::make('customer#1234'),
            'role_id' => $customerRole->role_id,
            'is_active' => true,
        ]);
    }
}
