<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            // Users
            'users.view', 'users.create', 'users.edit', 'users.delete',
            // Stores
            'stores.view', 'stores.create', 'stores.edit', 'stores.delete',
            // Products
            'products.view', 'products.create', 'products.edit', 'products.delete',
            // Categories
            'categories.view', 'categories.create', 'categories.edit', 'categories.delete',
            // Customers
            'customers.view', 'customers.create', 'customers.edit', 'customers.delete',
            // Cash
            'cash.open_session', 'cash.close_session', 'cash.movements', 'cash.view_reports',
            // Sales
            'sales.create', 'sales.view', 'sales.refund', 'sales.cancel',
            // Fiscal
            'fiscal.send', 'fiscal.view',
            // Reports
            'reports.view',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'sanctum']);
        }

        $admin = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $admin->syncPermissions(Permission::where('guard_name', 'web')->get());
        $adminApi = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'sanctum']);
        $adminApi->syncPermissions(Permission::where('guard_name', 'sanctum')->get());

        $shopOwnerPerms = [
            'stores.view', 'stores.edit',
            'products.view', 'products.create', 'products.edit', 'products.delete',
            'categories.view', 'categories.create', 'categories.edit', 'categories.delete',
            'customers.view', 'customers.create', 'customers.edit', 'customers.delete',
            'users.view', 'users.create', 'users.edit',
            'cash.open_session', 'cash.close_session', 'cash.movements', 'cash.view_reports',
            'sales.create', 'sales.view', 'sales.refund', 'sales.cancel',
            'fiscal.send', 'fiscal.view',
            'reports.view',
        ];
        foreach (['web', 'sanctum'] as $guard) {
            $role = Role::firstOrCreate(['name' => 'shop_owner', 'guard_name' => $guard]);
            $role->syncPermissions(Permission::whereIn('name', $shopOwnerPerms)->where('guard_name', $guard)->get());
        }

        $operatorPerms = [
            'products.view',
            'customers.view', 'customers.create', 'customers.edit',
            'cash.open_session', 'cash.close_session', 'cash.movements',
            'sales.create', 'sales.view',
            'fiscal.view',
        ];
        foreach (['web', 'sanctum'] as $guard) {
            $role = Role::firstOrCreate(['name' => 'operator', 'guard_name' => $guard]);
            $role->syncPermissions(Permission::whereIn('name', $operatorPerms)->where('guard_name', $guard)->get());
        }
    }
}
