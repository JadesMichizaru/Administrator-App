<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'company_id' => [
                'id' => $this->companies->id,
                'name' => $this->companies->name,
                'owner_name' => $this->companies->owner_name
            ],
            'category_id' => [
                'id' => $this->categories->id,
                'name' => $this->categories->name
            ],
            'gtin' => $this->gtin,
            'name_en' => $this->name_en,
            'name_fr' => $this->name_fr,
            'desc_en' => $this->desc_en,
            'desc_fr' => $this->desc_fr,
            'brand' => $this->brand,
            'origin' => $this->origin,
            'gross_weight' => $this->gross_weight,
            'weight_unit' => $this->weight_unit,
            'is_hidden' => (bool)$this->is_hidden,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at
        ];
    }
}
