<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Photo extends Model
{
    use HasFactory;

    protected $guarded = [
    ];
    protected $fillable = [
        'full_name',
        'path',
    ];

    public function photoable()
    {
        return $this->morphTo();
    }

    public function products()
    {
        return $this->hasMany(Product::class, 'product_id', 'id');
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'product_user')->withTimestamps();
    }
}
