<?php

namespace App\Providers;

use App\Models\Order;
use App\Observers\OrderObServer;
use App\Policies\RolePolicy;
use Illuminate\Support\ServiceProvider;
use Spatie\Permission\Models\Role;

class AppServiceProvider extends ServiceProvider
{
 protected $policies = [
        Role::class => RolePolicy::class,
    ];

   public function boot(): void
{
    Order::observe(OrderObServer::class);
}
}
