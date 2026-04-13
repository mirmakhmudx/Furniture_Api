<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserAddressSeeder extends Seeder
{


    public function run(): void
    {
        $users = User::all();

        foreach ($users as $user) {
            $user->addresses()->firstOrCreate([
                'region' => 'Tashkent',
                'district' => 'Mirabad',
                'street' => 'Mingurik mahalla',
                'home' => '777',
            ], [
                'latitude' => '41.3123131',
                'longitude' => '41.42141412',
            ]);
        }
    }

}
