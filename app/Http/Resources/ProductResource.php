<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\StockResource;
class ProductResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $discountPrice = null;

        $discount = $this->getDiscount?->first();

        if ($discount) {
            if (!is_null($discount->sum)) {
                $discountPrice = (int) $this->price - (int) $discount->sum;
            } elseif (!is_null($discount->percent)) {
                $discountPrice = (int) round(
                    $this->price * (100 - (float) $discount->percent) / 100
                );
            }
        }

        return [
            'id' => $this->id,
            'name' => $this->getTranslations('name'),
            'description' => $this->getTranslations('description'),
            'price' => $this->price,
            'inventory' => StockResource::collection($this->stocks),
            'category' => $this->category,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'discount' => $this->getDiscount,
            'discount_price' => $discountPrice,
            'photos' => PhotoResource::collection($this->photos),
        ];
    }
}

