<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;

class DeliveryMethod extends Model
{
    /** @use HasFactory<\Database\Factories\DeliveryMethodFactory> */
    use HasFactory, HasTranslations, SoftDeletes;
    protected $fillable =
        [
            'name',
            'estimate_time',
            'sum',
        ];

    protected $casts = [
        'name' => 'array',
        'estimate_time' => 'array',
    ]  ;

    public array $translatable = ["name", "estimate_time"];
    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}

