<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSettingsRequest;
use App\Http\Requests\UpdateSettingsRequest;
use App\Http\Resources\SettingsResource;
use App\Models\Settings;

class SettingsController extends Controller
{
    public function index()
    {
        return SettingsResource::collection(Settings::all());
    }
}
