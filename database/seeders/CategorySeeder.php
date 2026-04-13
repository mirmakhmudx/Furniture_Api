<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        Category::create([
            'name_uz' => 'Stol',
            'name_en' => 'Table',
        ]);

        Category::create([
            'name_uz' => 'Divan',
            'name_en' => 'Sofa',
        ]);

        Category::create([
            'name_uz' => 'Yotoq',
            'name_en' => 'Bed',
        ]);

         $category = Category::create([
            'name_uz' => 'Kreslo',
            'name_en' => 'Chair',
        ]);

         $category->childCategories()->create([
             'name_uz' => 'Oyin uchun stul',
             'name_en' => 'Gaminf',
         ]);
        $category->childCategories()->create([
            'name_uz' => 'Ofiss uchun',
            'name_en' => 'Office',
        ]);
        $childCategory = $category->childCategories()->create([
            'name_uz' => 'kkd',
            'name_en' => 'kkd',
        ]);
        $childCategory->childCategories()->create([
            'name_uz' => 'sss',
            'name_en' => 'sss',
        ]);
        $childCategory->childCategories()->create([
            'name_uz' => 'ddd',
            'name_en' => 'ddd',
        ]);
        $childCategory->childCategories()->create([
            'name_uz' => 'fff',
            'name_en' => 'fff',
        ]);

        Category::create([
            'name_uz' => 'Mashhuri',
            'name_en' => 'Popular',
        ]);
    }
}
