<?php

namespace App\Http\Controllers\Payment;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUserCardTypeRequest;
use App\Http\Requests\UpdateUserCardTypeRequest;
use App\Models\UserCardType;


class UserCardTypeController extends Controller
{
    public function index()
    {
        return UserCardType::all();
    }
}
