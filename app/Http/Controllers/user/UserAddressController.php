<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUserAddressRequest;
use App\Http\Requests\UpdateUserAddressRequest;
use App\Models\UserAddress;

class UserAddressController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    public function index()
    {
        return auth()->user()->addresses()->get()->toArray();
    }

    public function store(StoreUserAddressRequest $request)
    {
       $address =  auth()->user()->addresses()->create([
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'region' => $request->region,
            'district' => $request->district,
            'street' => $request->street,
            'home' => $request->home,
        ]);
        return $this->success('address created', $address->toArray(), 201);
    }
}
