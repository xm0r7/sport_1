<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RbacSeeder extends Seeder
{
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $perms = [
            'employees.view','employees.create','employees.update','employees.delete',
            'coaches.view','coaches.create','coaches.update','coaches.delete',
            'members.view','members.create','members.update','members.delete',
            'subscriptions.view','subscriptions.create','subscriptions.update','subscriptions.delete',
            'payments.view','payments.create','payments.update','payments.delete',
            'attendance.view','attendance.create','attendance.update','attendance.delete',
            'subscription-types.view','subscription-types.create','subscription-types.update','subscription-types.delete',
            'reports.view',
            'settings.view','settings.update',
            'activity-logs.view',
            'users.view','users.create','users.update','users.delete',
        ];

        foreach ($perms as $p) {
            Permission::firstOrCreate(['name' => $p]);
        }

        $admin   = Role::firstOrCreate(['name' => 'admin']);
        $coach   = Role::firstOrCreate(['name' => 'coach']);
        $employee= Role::firstOrCreate(['name' => 'employee']);
        $member  = Role::firstOrCreate(['name' => 'member']);

        $admin->syncPermissions(Permission::all());
        $employee->syncPermissions([
            'members.view','members.create','members.update',
            'subscriptions.view','subscriptions.create','subscriptions.update',
            'payments.view','payments.create',
            'attendance.view','attendance.create',
        ]);
        $coach->syncPermissions([
            'members.view',
            'attendance.view','attendance.create',
        ]);
        // member بلا صلاحيات إدارية الآن
    }
}
