<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Spatie\Translatable\HasTranslations;

class Settings extends Model
{
    use HasFactory, HasTranslations;
    protected $guarded = [
        'name',
        'type',
        'value'
    ];
    protected $casts = [
        'name'  => 'array',
        'value' => 'array',
    ];


    public array $translatable = ['name'];

    public function values():  MorphMany
    {
        return $this->morphMany(Value::class, 'valueable');
    }

    public function users():  HasMany
    {
        return $this->hasMany(User::class);
    }

    public function userSettings()
    {
        return $this->hasMany(UserSettings::class, 'setting_id', 'id');
    }



}
