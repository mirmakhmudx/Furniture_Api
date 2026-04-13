<?php

namespace Database\Seeders;
use Database\Seeders\PaymentTypeSeeder;

use App\Models\UserCardType;
use Database\Seeders\UserCardTypeSeeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
       $this->call([
        AttributeSeeder::class,
        RolePermissionSeeder::class,
        CategorySeeder::class,
        UserSeeder::class,
        AttributeSeeder::class,
        ValueSeeder::class,
        ProductSeeder::class,
        DeliveryMethodSeeder::class,
        UserAddressSeeder::class,
        StatusSeeder::class,
        SettingsSeeder::class,
        UserCardTypeSeeder::class,
        PaymentTypeSeeder::class,
       ]);
    }
}
