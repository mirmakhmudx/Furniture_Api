<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CategoryResource extends JsonResource
{

    public function toArray(Request $request): array
    {
        return
        [
            'id' => $this->id,
            'icon' => $this->icon,
            'order' => $this->order,
            'parent_id' => $this->parent_id,
            'name_uz' => $this->name_uz,
            'name_en' => $this->name_en,
            'childCategories' => CategoryResource::collection($this->whenLoaded('childCategories')
            ),
        ];
    }
}
