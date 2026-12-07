<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePurchaseRequest;
use App\Http\Requests\UpdatePurchaseRequest;
use App\Http\Resources\PurchaseResource;
use App\Models\Purchase;
use App\Services\PurchaseService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class PurchaseController extends Controller
{
    public function __construct(
        protected PurchaseService $purchaseService
    ) {}

    public function index(): AnonymousResourceCollection
    {
        $purchases = $this->purchaseService->paginate();

        return PurchaseResource::collection($purchases);
    }

    public function store(StorePurchaseRequest $request): PurchaseResource
    {
        $purchase = $this->purchaseService->create(
            $request->validated()
        );

        $purchase->load(['items.product', 'supplier']);

        return new PurchaseResource($purchase);
    }

    public function show(Purchase $purchase): PurchaseResource
    {
        $purchase->load(['items.product', 'supplier']);

        return new PurchaseResource($purchase);
    }

    public function update(  UpdatePurchaseRequest $request,  Purchase $purchase ): PurchaseResource {
        $this->purchaseService->update( $purchase, $request->validated());

        return new PurchaseResource(
            $purchase->fresh(['items.product', 'supplier'])
        );
    }

    public function destroy(Purchase $purchase): JsonResponse
    {
        $this->purchaseService->delete($purchase);

        return response()->json([
            'message' => 'Purchase deleted successfully.',
        ]);
    }
}
