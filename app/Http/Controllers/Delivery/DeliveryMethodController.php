<?php

namespace App\Http\Controllers\Delivery;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDeliveryMethodRequest;
use App\Http\Requests\UpdateDeliveryMethodRequest;
use App\Models\DeliveryMethod;

class DeliveryMethodController extends Controller
{
    public function index()
    {
        return DeliveryMethod::all();
    }
}
