<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Carbon;
use Spatie\Translatable\HasTranslations;

class Product extends Model
{
    use HasFactory, HasTranslations;
    public array $translatable = ['name', 'description'];

    protected $fillable = [
        'name',
        'description',
        'price',
        'category_id',
    ];

    protected $casts = [
        'attributes' => 'array',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function stocks()
    {
        return $this->hasMany(Stock::class, 'product_id', 'id');
    }
    public function stockById($stockId)
    {
        return $this->stocks()->where('id', $stockId)->firstOrFail();
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'product_user')->withTimestamps();
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function photos(): MorphMany
    {
        return $this->morphMany(Photo::class, 'photoable');
    }

    public function discounts()
    {
        return $this->hasMany(Discount::class);
    }

    public function activeDiscount()
    {
        return $this->discounts->first(function ($discount) {

            if ($discount->from === null && $discount->to === null) {
                return true;
            }

            if (
                $discount->from &&
                $discount->to &&
                now()->between($discount->from, $discount->to)
            ) {
                return true;
            }

            return false;
        });
    }
}
