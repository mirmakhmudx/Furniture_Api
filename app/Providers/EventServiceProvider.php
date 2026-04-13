<?php

namespace App\Providers;

use App\Models\Order;
use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Support\ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
  
protected $listen = [
    Registered::class => [
        SendEmailVerificationNotification::class
    ],];

    protected $observers = [
        Order::class => [\App\Observers\OrderObserver::class],
    ];
}
