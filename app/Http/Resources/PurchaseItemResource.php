<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PurchaseItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'             => $this->id,
            'product_id'     => $this->product_id,
            'product_name'   => $this->whenLoaded('product', fn () => $this->product?->name),
            'purchase_price' => $this->purchase_price,
            'quantity'       => $this->quantity,
            'expiry_date'    => $this->expiry_date,
            'total'          => $this->total,
        ];
    }
}

        // 'purchase_id',

        // 'product_id',

        // 'purchase_price',

        // 'quantity',

        // 'expiry_date',

        // 'total',
