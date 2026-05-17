<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = [
            'view_employees', 'create_employees', 'update_employees', 'delete_employees',
            'view_departments', 'view_positions', 'view_locations', 'view_education', 'view_skills',
            'view_attendances',
            'view_leave_requests',
            'view_payslips',
            'view_performance_reviews',
            'view_job_postings',
            'view_reports',
            'manage_settings',
        ];

        $permissionModels = collect($permissions)->map(
            fn ($permission) => Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web',
            ])
        );

        $superAdmin = Role::findOrCreate('super-admin', 'web');
        $hrManager = Role::findOrCreate('hr-manager', 'web');
        $employee = Role::findOrCreate('employee', 'web');

        $superAdmin->syncPermissions($permissionModels);
        $hrManager->syncPermissions($permissionModels->where('name', '!=', 'manage_settings'));
        $employee->syncPermissions($permissionModels->whereIn('name', ['view_attendances', 'view_leave_requests', 'view_payslips', 'view_performance_reviews']));

        $superAdminUser = User::firstOrCreate(
            ['email' => 'superadmin@kawani.test'],
            [
                'name' => 'Super Administrator',
                'password' => Hash::make('password'),
                'is_active' => true,
            ]
        );

        $superAdminUser->assignRole($superAdmin);
    }
}
