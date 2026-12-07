<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SupplierPaymentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,

            'receipt_number' => $this->receipt_number,

            'supplier' => [
                'id' => $this->supplier?->id,
                'name' => $this->supplier?->name,
                'phone' => $this->supplier?->phone,
                'balance' => $this->supplier?->balance,
            ],

            'payment_date' => $this->payment_date,

            'amount' => $this->amount,

            'payment_method' => $this->payment_method,

            'notes' => $this->notes,

            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
