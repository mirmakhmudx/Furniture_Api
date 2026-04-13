<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            ['email' => 'john.doe@example.com', 'name' => 'John', 'phone' => '1234567890', 'role' => 'admin'],
            ['email' => 'admin.doe@example.com', 'name' => 'Admin', 'phone' => '1234567899', 'role' => 'editor'],
            ['email' => 'sanjar.doe@example.com', 'name' => 'Sanjar', 'phone' => '1234544899', 'role' => 'shop-manager'],
            ['email' => 'muslima.doe@example.com', 'name' => 'Muslima', 'phone' => '1234557899', 'role' => 'helpest-support'],
            ['email' => 'customer.doe@example.com', 'name' => 'Customer', 'phone' => '12345678999', 'role' => 'customer'],
        ];

        foreach ($users as $data) {

            $role = Role::firstOrCreate(['name' => $data['role']]);

            $user = User::updateOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'phone' => $data['phone'],
                    'password' => Hash::make('password'),
                ]
            );

            $user->syncRoles([$role->name]);
        }
        User::factory()
            ->count(10)
            ->create()
            ->each(function ($user) {
                $user->assignRole('customer');
            });
    }
}

