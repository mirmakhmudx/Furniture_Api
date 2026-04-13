<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Translatable\HasTranslations;
use Symfony\Component\Routing\Loader\AttributeClassLoader;

class Value extends Model
{
    /** @use HasFactory<\Database\Factories\ValueFactory> */
    use HasFactory;
    use HasTranslations;
    protected $fillable = [
        'name',
        'attribute_id',
        'product_id'
    ];

    public array $translatable = ["name",];

    public function valueable(): BelongsTo
    {
        return $this->morphTo();
    }


}
