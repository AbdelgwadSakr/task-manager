<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            'manage projects',
            'manage tasks',
            'view assigned tasks',
            'update task status',
            'upload task attachments',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $employeeRole = Role::firstOrCreate(['name' => 'employee']);

        $adminRole->syncPermissions([
            'manage projects',
            'manage tasks',
            'view assigned tasks',
            'update task status',
            'upload task attachments',
        ]);

        $employeeRole->syncPermissions([
            'view assigned tasks',
            'update task status',
            'upload task attachments',
        ]);

        $admin = User::firstOrCreate(
            ['email' => 'admin@company.test'],
            [
                'name' => 'Company Admin',
                'password' => Hash::make('password'),
            ]
        );

        if (! $admin->hasRole($adminRole)) {
            $admin->assignRole($adminRole);
        }

        $employee = User::firstOrCreate(
            ['email' => 'employee@company.test'],
            [
                'name' => 'Employee One',
                'password' => Hash::make('password'),
            ]
        );

        if (! $employee->hasRole($employeeRole)) {
            $employee->assignRole($employeeRole);
        }
    }
}