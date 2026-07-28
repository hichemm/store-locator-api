<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // empty cache
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        /*
        |--------------------------------------------------------------------------
        | Permissions Stores
        |--------------------------------------------------------------------------
        */
        Permission::firstOrCreate(['name' => 'stores.view']);
        Permission::firstOrCreate(['name' => 'stores.create']);
        Permission::firstOrCreate(['name' => 'stores.update']);
        Permission::firstOrCreate(['name' => 'stores.delete']);

        /*
        |--------------------------------------------------------------------------
        | Roles
        |--------------------------------------------------------------------------
        */
        $admin   = Role::firstOrCreate(['name' => 'admin']);
        $manager = Role::firstOrCreate(['name' => 'manager']);
        $user    = Role::firstOrCreate(['name' => 'user']);

        /*
        |--------------------------------------------------------------------------
        | Assign Permissions
        |--------------------------------------------------------------------------
        */

        // Manager : CRUD stores
        $manager->givePermissionTo([
            'stores.view',
            'stores.create',
            'stores.update',
            'stores.delete',
        ]);

        // User : 
        $user->givePermissionTo([
            'stores.view',
        ]);

    }
}
