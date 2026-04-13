<?php

namespace Database\Seeders;

use App\Models\Settings;
use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        $language = Settings::create([
            'name'  => ['uz' => 'Til', 'en' => 'Language'],
            'type'  => 'select',
            'value' => 'uz',
        ]);

        $language->values()->create([
            'name' => ['uz' => 'O‘zbekcha', 'en' => 'Uzbek'],
        ]);
        
        $language->values()->create([
            'name' => ['uz' => 'Inglizcha', 'en' => 'English'],
        ]);

        $currency = Settings::create([
            'name'  => ['uz' => 'Pul birligi', 'en' => 'Currency'],
            'type'  => 'select',
            'value' => 'uzs',
        ]);

        $currency->values()->create([
            'name' => ['uz' => "So'm", 'en' => 'Sum'],
        ]);

        $currency->values()->create([
            'name' => ['uz' => 'Dollar', 'en' => 'Dollar'],
        ]);

        Settings::create([
            'name'  => ['uz' => 'Tungi rejim', 'en' => 'Dark mode'],
            'type'  => 'switch',
            'value' => false, 
        ]);
        
        Settings::create([
            'name'  => ['uz' => 'Xabarnomalar', 'en' => 'Notifications'],
            'type'  => 'switch',
            'value' => true, 
        ]);
    }
}
