<?php

namespace Database\Seeders;

use App\Models\Attribute;
use App\Models\Value;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ValueSeeder extends Seeder
{

    public function run(): void
    {

        $attribute = Attribute::find(1);


      $attribute->values()->create([
          'name' => ['en' => 'Red', 'uz' => 'Qizil'],
      ]);
        $attribute->values()->create([
          'name' => ['en' => 'Black', 'uz' => 'Qora'],
      ]);
        $attribute->values()->create([
          'name' => ['en' => 'Green', 'uz' => 'Yashil'],
      ]);


        $attribute = Attribute::find(2);
        
        $attribute->values()->create([
          'name' => ['en' => 'MDF', 'uz' => 'MDF'],
      ]);
        $attribute->values()->create([
          'name' => ['en' => 'LDSP', 'uz' => 'LDSP'],
      ]);

    }
}
