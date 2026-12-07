<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SaleItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,

            'product' => [
                'id' => $this->product?->id,
                'name' => $this->product?->name,
            ],

            'sale_price' => $this->sale_price,
            'quantity' => $this->quantity,
            'total' => $this->total,
        ];
    }
}
