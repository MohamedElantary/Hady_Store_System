<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReportResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'sales_total' => $this['salesTotal'],
            'purchases_total' => $this['purchasesTotal'],
            'profit' => $this['profit'],
            'customer_due' => $this['customerDue'],
            'supplier_due' => $this['supplierDue'],
        ];
    }
}
