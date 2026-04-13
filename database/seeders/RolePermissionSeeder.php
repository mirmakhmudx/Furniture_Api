<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            'role:viewAny','role:view','role:assign','role:create','role:update','role:delete','role:restore',
            'order:viewAny','order:view','order:create','order:update','order:delete','order:restore',
            'permission:viewAny','permission:view','permission:assign','permission:create','permission:update','permission:delete','permission:restore',
            'user:viewAny','user:view','user:create','user:update','user:delete',
            'product:viewAny','product:view','product:create','product:update','product:delete','product:restore',
            'stats:view',
            'post:viewAny','post:view','post:create','post:update','post:delete','post:restore',
            'news:viewAny','news:view','news:create','news:update','news:delete','news:restore',
            'chat:viewAny','chat:view','chat:create','chat:update','chat:delete','chat:restore',
            'email:viewAny','email:view','email:create','email:update','email:delete','email:restore',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'api',
            ]);
        }

        Role::firstOrCreate([
            'name' => 'admin',
            'guard_name' => 'api',
        ])->syncPermissions($permissions);

        Role::firstOrCreate([
            'name' => 'shop-manager',
            'guard_name' => 'api',
        ])->syncPermissions($permissions);

        Role::firstOrCreate([
            'name' => 'editor',
            'guard_name' => 'api',
        ])->syncPermissions([
            'post:viewAny','post:view','post:create','post:update','post:delete','post:restore',
            'news:viewAny','news:view','news:create','news:update','news:delete','news:restore',
        ]);

        Role::firstOrCreate([
            'name' => 'customer',
            'guard_name' => 'api',
        ]);

        Role::firstOrCreate([
            'name' => 'helpdesk-support',
            'guard_name' => 'api',
        ])->syncPermissions([
            'chat:viewAny','chat:view','chat:create','chat:update','chat:delete','chat:restore',
            'email:viewAny','email:view','email:create','email:update','email:delete','email:restore',
        ]);
    }
}