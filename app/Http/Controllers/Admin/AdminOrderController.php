<?php

namespace App\Http\Controllers\Admin;

use App\Filters\AdminOrderFilter;
use App\Http\Controllers\Controller;
use App\Http\Resources\OrderResource;
use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AdminOrderController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    public function index(Request $request, AdminOrderFilter $filter)
{
    $this->authorize('viewAny', Order::class);

    $orders = $filter
        ->apply(
            Order::with([
                'user',
                'status',
                'payment_type',
                'delivery_method',
                'address',
            ]),
            $request->all()
        )
        ->latest()
        ->paginate($request->paginate ?? 20);

    return OrderResource::collection($orders);
}
}
