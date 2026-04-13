<?php

namespace Database\Seeders;
use App\Models\UserCardType;   // <-- shu joy
use Illuminate\Database\Seeder;

class UserCardTypeSeeder extends Seeder
{
    public function run(): void
    {
        UserCardType::create([
            'name' => 'uzcard',
            'code' => 'uzcard',
            'icon' => 'uzcard',
        ]);
        UserCardType::create([
            'name' => 'humo',
            'code' => 'humo',
            'icon' => 'humo',
        ]);
        UserCardType::create([
            'name' => 'viza',
            'code' => 'viza',
            'icon' => 'viza',
        ]);
    }
}
