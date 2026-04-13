<?php

namespace App\Http\Controllers\Status;

use App\Http\Controllers\Controller;
use App\Http\Requests\ChangeOrderStatusRequest;
use App\Models\Order;
use App\Models\Status;

class StatusOrderController extends Controller
{
    public function store(Status $status, ChangeOrderStatusRequest $request)
    {
        $order = Order::findOrFail($request['order_id']);
        $order->update(['status_id' =>$status->id]);
        return response(['success' => true, 'message' => 'Order status updated successfully']);
    }
}
