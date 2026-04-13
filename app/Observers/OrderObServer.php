<?php

namespace App\Observers;

use App\Models\Order;
use Illuminate\Notifications\Notification;
use Mockery\Matcher\Not;

class OrderObServer
{
   public function updated(Order $order): void
{
    if ($order->wasChanged('status_id')) {

        $notification = ucfirst($order->status->code);
        $class = "App\\Notifications\\Order\\" . $notification;

        if (class_exists($class)) {
            $order->user->notify(new $class($order));
        }
    }
}

}
