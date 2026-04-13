<?php

namespace App\Http\Resources;

use App\Models\Stock;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $productsSum = collect($this->products ?? [])
            ->sum(fn ($p) => ((float)$p['price']) * ((int)$p['quantity']));

        $deliveryFee = (float) (
            ($this->delivery_method['sum'] ?? null)
            ?? ($this->deliveryMethod->sum ?? null)
            ?? 0
        );
        $total = $productsSum + max(0, $deliveryFee);

        $inventory = collect($this->products ?? [])->map(function ($p) {

            $stock = Stock::find($p['stock_id']);

            return [
                'product_id' => $p['product_id'],
                'stock_id'   => $p['stock_id'],
                'ordered_qty'=> $p['quantity'],
                'price'      => $p['price'],
                'available_qty' => $stock->quantity ?? null,
                'added_price'   => $stock->added_price ?? null,
                'attributes'    => $stock
                    ? json_decode($stock->getRawOriginal('attributes'), true)
                    : null,
            ];
        });

            return
            [
                'id' => $this->id,
                'comment' => $this->comment,
                'sum' => $this->sum,
                'user' => $this->user,
                'status' =>$this->status,
                'products' => $this->products,
                'inventory' => $inventory,
                'address' => $this->address,
                'payment_type' => $this->payment_type,
                'delivery_method' => $this->delivery_method,
                'products_sum' => $productsSum,
                'delivery_fee' => max(0, $deliveryFee),
                'total'        => $productsSum + max(0, $deliveryFee),

            ];
    }
}
