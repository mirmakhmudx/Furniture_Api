<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Stock;
use App\Models\UserAddress;
use App\Models\DeliveryMethod;
use Illuminate\Support\Facades\DB;

class OrderService
{
    public function create($request, $user)
    {
        $address = UserAddress::where('user_id', $user->id)->first();

        if (!$address) {
            abort(422, 'User address not found');
        }

        $deliveryMethod = DeliveryMethod::findOrFail($request->delivery_method_id);

        return DB::transaction(function () use ($request, $user, $address, $deliveryMethod) {

            $sum = 0;
            $products = [];

            foreach ($request->products as $p) {

                $product = Product::findOrFail($p['product_id']);

                $stock = Stock::where('id', $p['stock_id'])
                    ->where('product_id', $product->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($stock->quantity < $p['quantity']) {
                    abort(422, 'Omborda yetarli miqdor yo‘q');
                }

                $price = (float) $product->price;
                $qty   = (int) $p['quantity'];

                $sum += $price * $qty;

                $products[] = [
                    'product_id' => $product->id,
                    'stock_id'   => $stock->id,
                    'price'      => $price,
                    'quantity'   => $qty,
                ];

                $stock->decrement('quantity', $qty);
            }

            if ($sum <= 0) {
                abort(422, 'Buyurtma uchun mahsulot topilmadi');
            }

            $deliveryFee = (float) ($deliveryMethod->sum ?? 0);
            $total = $sum + max(0, $deliveryFee);

            $order = $user->orders()->create([
                'comment'            => $request->comment,
                'delivery_method_id' => $deliveryMethod->id,
                'payment_type_id'    => $request->payment_type_id,
                'address_id'         => $address->id,
                'sum'                => $total,
                'status_id'          => in_array($request->payment_type_id, [1,2,3]) ? 1 : 10,
                'products'           => $products,
            ]);

            return [
                'order'        => $order,
                'products_sum' => $sum,
                'delivery_fee' => $deliveryFee,
                'total'        => $total,
            ];
        });
    }
}