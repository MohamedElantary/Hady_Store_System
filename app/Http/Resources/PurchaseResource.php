<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PurchaseResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'             => $this->id,
            'invoice_number' => $this->invoice_number,
            'purchase_date'  => $this->purchase_date,
            'subtotal'       => $this->subtotal,
            'discount'       => $this->discount,
            'total'          => $this->total,
            'paid'           => $this->paid,
            'due'            => $this->due,
            'payment_method' => $this->payment_method,
            'notes'          => $this->notes,

            'supplier' => [
                'id'   => $this->whenLoaded('supplier', fn () => $this->supplier?->id),
                'name' => $this->whenLoaded('supplier', fn () => $this->supplier?->name),
            ],

            'items' => PurchaseItemResource::collection($this->whenLoaded('items')),

            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}


    // 'supplier_id',     // المورد الذي تم الشراء منه.
    // 'invoice_number',  //رقم فاتورة الشراء
    // 'purchase_date',  // تاريخ الشراء.
    // 'subtotal',       // إجمالي المنتجات قبل الخصم.
    // 'discount',       // قيمة الخصم على الفاتورة.
    // 'total',         // الإجمالي النهائي بعد الخصم.
    // 'paid',          // المبلغ الذي تم دفعه للمورد.
    // 'due',           // المبلغ المتبقي للمورد.
    // 'payment_method',   // طريقة الدفع (Cash، Visa، ...).
    // 'notes',            //أي ملاحظات على الفاتورة.
