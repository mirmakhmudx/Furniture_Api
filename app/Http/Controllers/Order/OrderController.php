<?php

namespace App\Http\Controllers\Order;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreOrderRequest;
use App\Http\Resources\OrderResource;
use App\Models\DeliveryMethod;
use App\Models\Order;
use App\Models\Product;
use App\Models\Stock;
use App\Models\UserAddress;
use Illuminate\Support\Facades\DB;
use App\Services\OrderService;


class OrderController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    public function index()
    {
        if(request()->has('status_id'))
        {
            return $this->response(OrderResource::collection(auth()->user()->orders()->where('status_id', request('status_id'))->paginate(10)));
        }
        return $this->response([OrderResource::collection(auth()->user()->orders()->paginate(10))]);
    }

    public function store(StoreOrderRequest $request, OrderService $service)
    {
        $result = $service->create($request, $request->user());

        return $this->success('order created', [
        'order_id'     => $result['order']->id,
        'products_sum' => $result['products_sum'],
        'delivery_fee' => $result['delivery_fee'],
        'total'        => $result['total'],
        ], 201);
    }


    public function show(Order $order)
    {
        return $this->response([new OrderResource($order)]);
    }



    public function destroy($id)
    {
        $order = Order::withTrashed()->findOrFail($id);
        $this->authorize('delete', $order);

        if ($order->trashed()) {
            $order->forceDelete();
        } else {
            $order->delete();
        }
        return $this->success('deleted');
    }


}
