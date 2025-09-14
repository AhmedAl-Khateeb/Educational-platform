<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            'aboutUs',
            'roles',
            'notifications',
            'answers',
            'categories',
            'countries',
            'courses',
            'governorates',
            'grades',
            'homeworks',
            'lessons',
            'lessons_files',
            'packages',
            'questions',
            'sections',
            'student_homework_answers',
            'student_test_answers',
            'subscriptions',
            'tests',
            'test-questions',
            'privacy_policies',
            'send_notifications',
            'termsandcondition-update',
            'users',
            'students',
            'parents',
            'contact_us',
            'permissions',
            'viewActive',
            'admin-profile',
            'home',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'admin',
            ]);
        }

        $admin = Role::firstOrCreate([
            'name' => 'admin',
            'guard_name' => 'admin',
        ]);

        $adminPermissions = Permission::where('guard_name', 'admin')->pluck('name')->toArray();
        $admin->syncPermissions($adminPermissions);
    }
}
