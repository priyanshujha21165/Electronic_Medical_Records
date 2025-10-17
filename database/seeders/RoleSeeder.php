<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use App\Models\User;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Super Admin','Admin','Doctor','Pharmacist','Receptionist'] as $role) {
            Role::firstOrCreate(['name' => $role]);
        }

        // demo users
        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            ['name' => 'Admin', 'password' => bcrypt('password')]
        );
        $admin->assignRole('Super Admin');

        $doctor = User::firstOrCreate(
            ['email' => 'doctor@example.com'],
            ['name' => 'Dr. Strange', 'password' => bcrypt('password')]
        );
        $doctor->assignRole('Doctor');

        $pharmacist = User::firstOrCreate(
            ['email' => 'pharmacist@example.com'],
            ['name' => 'Pharma User', 'password' => bcrypt('password')]
        );
        $pharmacist->assignRole('Pharmacist');

        $reception = User::firstOrCreate(
            ['email' => 'reception@example.com'],
            ['name' => 'Reception User', 'password' => bcrypt('password')]
        );
        $reception->assignRole('Receptionist');
    }
}
