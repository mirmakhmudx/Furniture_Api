<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',

    ];


    protected $hidden = [
        'password',
        'remember_token',
    ];

    
    protected $guard_name = 'api'; 


    protected static function newFactory()
    {
        return \Database\Factories\UserFactory::new();
    }

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
        ];
    }


    public function favorites()
    {
        return $this->belongsToMany(\App\Models\Product::class, 'product_user', 'user_id', 'product_id', 'favorites')
            ->withTimestamps();
    }

    public function addresses()
    {
        return $this->hasMany(\App\Models\UserAddress::class);
    }

    public function orders()
    {
        return $this->hasMany(\App\Models\Order::class);
    }

    public function hasFavorite($favorite_id)
    {
        return$this->favorites()->where('product_id', $favorite_id)->exists();
    }

    public function reviews()
    {
        return $this->hasMany(\App\Models\Review::class);
    }

    public function setting()
    {
        return $this->hasMany(UserSettings::class, 'user_id', 'id');
    }

    public function settings()
    {
        return $this->hasMany(UserSettings::class, 'user_id', 'id');
    }

    public function paymentCards()
    {
        return $this->hasMany(UserPaymentCards::class, );
    }

    public function photos(): MorphMany
    {
        return $this->morphMany(Photo::class, 'photoable');
    }


}
