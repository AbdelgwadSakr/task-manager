<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(RolePermissionSeeder::class);

        $admin = User::firstOrCreate(
            ['email' => 'admin.demo@example.com'],
            [
                'name' => 'Admin Demo',
                'password' => Hash::make('AdminDemo123'),
                'email_verified_at' => now(),
            ]
        );

        if (! $admin->hasRole('admin')) {
            $admin->assignRole('admin');
        }

        $employee = User::firstOrCreate(
            ['email' => 'employee.demo@example.com'],
            [
                'name' => 'Employee Demo',
                'password' => Hash::make('EmployeeDemo123'),
                'email_verified_at' => now(),
            ]
        );

        if (! $employee->hasRole('employee')) {
            $employee->assignRole('employee');
        }
    }
}