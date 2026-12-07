<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,

            'name' => $this->name,
            'barcode' => $this->barcode,

            'purchase_price' => $this->purchase_price,
            'sale_price' => $this->sale_price,
            'minimum_sale_price' => $this->minimum_sale_price,

            'quantity' => $this->quantity,
            'reorder_level' => $this->reorder_level,

            'description' => $this->description,
            'is_active' => $this->is_active,

            'image' => $this->image,

            'profit_percentage' => $this->profit_percentage,

            'category' => new CategoryResource($this->whenLoaded('category')),
            'brand' => new BrandResource($this->whenLoaded('brand')),
            'unit' => new UnitResource($this->whenLoaded('unit')),

            'nearest_expire_date' => $this->nearest_expire_date,

            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
