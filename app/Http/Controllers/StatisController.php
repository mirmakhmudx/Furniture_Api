<?php

namespace App\Http\Controllers;

use App\Models\DeliveryMethod;
use App\Models\Order;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\LazyCollection;

class StatisController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }


    public function ordersCount(Request $request)
    {
        $from = Carbon::now()->subMonth();
        $to = Carbon::now();

        if($request->has(['from', 'to']))
        {
            $from = $request->from;
            $to = $request->to;
        }

        return $this->response(Order::query()
            ->whereBetween('created_at', [$from, Carbon::parse($to)->endOfDay()])
            ->whereRelation('status', 'code', 'closed')
            ->count());
    }


    public function ordersSalesCount(Request $request)
    {
        $from = Carbon::now()->subMonth();
        $to = Carbon::now();

        if($request->has(['from', 'to']))
        {
            $from = $request->from;
            $to = $request->to;
        }

        return $this->response(Order::query()
            ->whereBetween('created_at', [$from, Carbon::parse($to)->endOfDay()])
            ->whereRelation('status', 'code', 'closed')
            ->sum('sum'));
    }


    public function deliveryMethodRational(Request $request)
    {
        $from = Carbon::now()->subMonth();
        $to = Carbon::now();

        if ($request->has(['from', 'to'])) {
            $from = $request->from;
            $to = $request->to;
        }

        $responce = [];

        $allOrdersCount = Order::query()
            ->whereBetween('created_at', [$from, Carbon::parse($to)->endOfDay()])
            ->whereRelation('status', 'code', 'closed')
            ->count();

        foreach (DeliveryMethod::all() as $deliveryMethod) {
            $methodOrdersCount = $deliveryMethod->orders()
                ->whereBetween('created_at', [$from, $to])
                ->whereRelation('status', 'code', 'closed')
                ->count();

            $percentage = $allOrdersCount > 0
                ? round(($methodOrdersCount * 100) / $allOrdersCount, 2)
                : 0;

            $responce[] = [
                'name' => $deliveryMethod->getTranslation('name', 'estimate_time'),
                'percentage' => $percentage,
                'amount' => $methodOrdersCount,
            ];
        }

        return $this->response($responce);

    }


    public function OrdersCountByDay(Request $request)
    {
        $from = Carbon::now()->subMonth();
        $to = Carbon::now();

        if ($request->has(['from', 'to'])) {
            $from = Carbon::parse($request->from);
            $to = Carbon::parse($request->to);
        }

        $days = CarbonPeriod::create($from, $to);
        $responce = new Collection;

        LazyCollection::make($days->toArray())->each(function ($day) use ($responce) {
            $count = Order::query()
                ->whereBetween('created_at', [
                    $day->copy()->startOfDay(),
                    $day->copy()->endOfDay(),
                ])
                ->whereRelation('status', 'code', 'closed')
                ->count();

            $responce[] = [
                'date' => $day->format('Y-m-d'),
                'orders_count' => $count,
            ];
        });

        return $this->response($responce);
    }


}
