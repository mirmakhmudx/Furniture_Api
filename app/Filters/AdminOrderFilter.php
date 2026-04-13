<?php

namespace App\Filters;

use Illuminate\Database\Eloquent\Builder;
use Carbon\Carbon;

class AdminOrderFilter
{
    public function apply(Builder $query, array $filters): Builder
    {
        return $query
            ->when(isset($filters['user_id']), fn ($q) =>
                $q->where('user_id', $filters['user_id'])
            )
            ->when(isset($filters['delivery_method_id']), fn ($q) =>
                $q->where('delivery_method_id', $filters['delivery_method_id'])
            )
            ->when(isset($filters['payment_type_id']), fn ($q) =>
                $q->where('payment_type_id', $filters['payment_type_id'])
            )
            ->when(
                isset($filters['sum_from'], $filters['sum_to']),
                fn ($q) => $q->whereBetween('sum', [
                    $filters['sum_from'],
                    $filters['sum_to']
                ])
            )
            ->when(isset($filters['created_at']), function ($q) use ($filters) {
                $date = Carbon::parse($filters['created_at']);
                $q->whereBetween('created_at', [
                    $date->startOfDay(),
                    $date->endOfDay()
                ]);
            })
            ->when(
                isset($filters['from'], $filters['to']),
                fn ($q) => $q->whereBetween('created_at', [
                    Carbon::parse($filters['from'])->startOfDay(),
                    Carbon::parse($filters['to'])->endOfDay()
                ])
            );
    }
}