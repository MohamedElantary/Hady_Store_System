<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSaleRequest;
use App\Http\Requests\UpdateSaleRequest;
use App\Http\Resources\SaleResource;
use App\Models\Sale;
use App\Services\SaleService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class SaleController extends Controller
{
    public function __construct(
        protected SaleService $saleService
    ) {
    }

    /**
     * Display a listing of sales.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $sales = $this->saleService->paginate(
            $request->all()
        );

        $sales->load([
            'customer',
            'items.product',
        ]);

        return SaleResource::collection($sales);
    }

    /**
     * Store a newly created sale.
     */
    public function store(StoreSaleRequest $request): SaleResource
    {
        $sale = $this->saleService->create(
            $request->validated()
        );

        $sale->load([
            'customer',
            'items.product',
        ]);

        return new SaleResource($sale);
    }

    /**
     * Display the specified sale.
     */
    public function show(Sale $sale): SaleResource
    {
        $sale->load([
            'customer',
            'items.product',
        ]);

        return new SaleResource($sale);
    }

    /**
     * Update the specified sale.
     */
    public function update(
        UpdateSaleRequest $request,
        Sale $sale
    ): SaleResource {
        $this->saleService->update(
            $sale,
            $request->validated()
        );

        $sale->load([
            'customer',
            'items.product',
        ]);

        return new SaleResource($sale);
    }

    /**
     * Remove the specified sale.
     */
    public function destroy(Sale $sale)
    {
        $this->saleService->delete($sale);

        return response()->json([
            'message' => 'Sale deleted successfully.',
        ]);
    }
}
