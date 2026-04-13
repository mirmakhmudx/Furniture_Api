<?php

namespace Database\Seeders;

use App\Models\PaymentType;
use Illuminate\Database\Seeder;

class PaymentTypeSeeder extends Seeder
{
    public function run(): void
    {
        PaymentType::firstOrCreate(['name' => ['uz' => 'Naqd', 'en' => 'Cash']]);
        PaymentType::firstOrCreate(['name' => ['uz' => 'Terminal', 'en' => 'Terminal']]);
        PaymentType::firstOrCreate(['name' => ['uz' => 'Karta', 'en' => 'Card']]);
    }
}
