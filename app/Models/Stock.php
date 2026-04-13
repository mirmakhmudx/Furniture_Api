<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Stock extends Model
{
    use HasFactory;
    protected $fillable = [
        'product_id',
        'attributes',
        'quantity',
        'added_price',
    ];

    protected $casts = [
    'attributes' => 'array',
];


    public function products()
    {
        return $this->hasMany(Product::class, 'product_id', 'id');
    }

}
