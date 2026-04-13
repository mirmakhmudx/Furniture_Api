<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SettingsResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this-> getTranslations('name'),
            'type' => $this->type,
            'value' => ValueResource::collection($this->values)
        ];
    }
}
