<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Admin;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class AdminPermissionSeeder extends Seeder
{
    public function run(): void
    {
        $admin = Admin::first();
        if (!$admin) {
            $this->command->info('لا يوجد Admin لإعطائه الصلاحيات.');
            return;
        }

        $permissions = Permission::where('guard_name', 'admin')->get();
        $adminRole = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'admin']);
        $adminRole->syncPermissions($permissions);

        $admin->assignRole($adminRole);
    }
}
