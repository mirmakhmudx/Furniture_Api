<?php

namespace App\Http\Resources;

use App\Models\Attribute;
use App\Models\Value;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StockResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $result = [
            'stock_id'=> $this->id,
            'quantity' => $this->quantity,
            'added_price' => $this->added_price,
        ];
        return $this->appendAttributes($result);
    }

    private function appendAttributes(array $result): array
    {
        $attrs = json_decode($this->getRawOriginal('attributes'), true);
        if (!is_array($attrs)) {
            return $result;
        }
        foreach ($attrs as $stockAttribute) {
            $attributeId = $stockAttribute['attribute_id'] ?? null;
            $valueId     = $stockAttribute['value_id'] ?? null;
            if (!$attributeId || !$valueId) {
                continue;
            }
            $attribute = Attribute::find($attributeId);
            $value     = Value::find($valueId);

            if (!$attribute || !$value) {
                continue;
            }
            $result[$attribute->name] = $value->getTranslations('name');
        }
        return $result;
    }
}
