<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserCardType extends Model
{
    /** @use HasFactory<\Database\Factories\UserCardTypeFactory> */
    use HasFactory;

    protected $fillable = ['name', 'code' ,'icon'];

    public function user_payment_cards()
    {
        return $this->hasMany(UserPaymentCards::class, 'card_type_id');
    }
}
