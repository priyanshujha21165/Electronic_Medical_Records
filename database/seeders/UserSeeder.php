<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Seed all default roles and users.
     */
    public function run(): void
    {
        // 1️⃣ Create roles
        $roles = ['Super Admin', 'Admin', 'Receptionist', 'Doctor', 'Pharmacist'];

        foreach ($roles as $role) {
            Role::firstOrCreate(['name' => $role]);
        }

        // 2️⃣ Super Admin
        $superAdmin = User::updateOrCreate(
            ['email' => 'superadmin@example.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('SuperAdmin@123'),
            ]
        );
        $superAdmin->syncRoles(['Super Admin']);

        // 3️⃣ Admin
        $admin = User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('Admin@123'),
            ]
        );
        $admin->syncRoles(['Admin']);

        // 4️⃣ Receptionist
        $receptionist = User::updateOrCreate(
            ['email' => 'reception@example.com'],
            [
                'name' => 'Receptionist User',
                'password' => Hash::make('Reception@123'),
            ]
        );
        $receptionist->syncRoles(['Receptionist']);

        // 5️⃣ Doctor
        $doctor = User::updateOrCreate(
            ['email' => 'doctor@example.com'],
            [
                'name' => 'Dr. Priya Sharma',
                'password' => Hash::make('Doctor@123'),
            ]
        );
        $doctor->syncRoles(['Doctor']);

        // 6️⃣ Pharmacist
        $pharmacist = User::updateOrCreate(
            ['email' => 'pharmacist@example.com'],
            [
                'name' => 'Pharmacist User',
                'password' => Hash::make('Pharmacist@123'),
            ]
        );
        $pharmacist->syncRoles(['Pharmacist']);

        $this->command->info('✅ All default roles and users created successfully!');
    }
}
