<?php

namespace Database\Seeders;

use App\Models\Status;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StatusSeeder extends Seeder
{
    public function run(): void
    {
        Status::create([
            'name' => ['uz' => 'Yangi', 'en' => 'New'],
            'code' => 'new',
            'for' => 'order'
        ]);
        Status::create([
            'name' => ['uz' => 'Tasdiqlandi', 'en' => 'Tasdiqlandi'],
            'code' => 'confirmed',
            'for' => 'order'
        ]);
        Status::create([
            'name' => ['uz' => 'Ishlanyabdi', 'en' => 'Ishlanyabdi'],
            'code' => 'processing',
            'for' => 'order'
        ]);
        Status::create([
            'name' => ['uz' => 'Yetkazib berilmoqda', 'en' => 'Yetkazib berilmoqda'],
            'code' => 'shipping',
            'for' => 'order'
        ]);
        Status::create([
            'name' => ['uz' => 'Yetkazib berildi', 'en' => 'Yetkazib berildi'],
            'code' => 'completed',
            'for' => 'order'
        ]);
        Status::create([
            'name' => ['uz' => 'Yopildi', 'en' => 'Yopildi'],
            'code' => 'closed',
            'for' => 'order'
        ]);
        Status::create([
            'name' => ['uz' => 'bekor qilindi', 'en' => 'bekor qilindi'],
            'code' => 'cancelled',
            'for' => 'order'
        ]);
        Status::create([
            'name' => ['uz' => 'pul qaytarildi', 'en' => 'pul qaytarildi'],
            'code' => 'refunded',
            'for' => 'order'
        ]);
        Status::create([
            'name' => ['uz' => 'tolov kutilmoqda', 'en' => 'tolov kutilmoqda'],
            'code' => 'waiting payment',
            'for' => 'order'
        ]);
        Status::create([
            'name' => ['uz' => 'tolov kutilmoqda', 'en' => 'tolov kutilmoqda'],
            'code' => 'waiting payment',
            'for' => 'order'
        ]);
    }
}
