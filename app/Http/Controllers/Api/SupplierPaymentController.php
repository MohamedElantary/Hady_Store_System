<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSupplierPaymentRequest;
use App\Http\Requests\UpdateSupplierPaymentRequest;
use App\Http\Resources\SupplierPaymentResource;
use App\Models\SupplierPayment;
use App\Services\SupplierPaymentService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class SupplierPaymentController extends Controller
{
    public function __construct(
        protected SupplierPaymentService $supplierPaymentService
    ) {
    }

    public function index(): AnonymousResourceCollection
    {
        $supplierPayments = $this->supplierPaymentService->paginate();

        $supplierPayments->load('supplier');

        return SupplierPaymentResource::collection($supplierPayments);
    }

    public function store(
        StoreSupplierPaymentRequest $request
    ): SupplierPaymentResource {
        $supplierPayment = $this->supplierPaymentService->create(
            $request->validated()
        );

        $supplierPayment->load('supplier');

        return new SupplierPaymentResource($supplierPayment);
    }

    public function show(
        SupplierPayment $supplierPayment
    ): SupplierPaymentResource {
        $supplierPayment->load('supplier');

        return new SupplierPaymentResource($supplierPayment);
    }

    public function update(
        UpdateSupplierPaymentRequest $request,
        SupplierPayment $supplierPayment
    ): SupplierPaymentResource {
        $this->supplierPaymentService->update(
            $supplierPayment,
            $request->validated()
        );

        $supplierPayment->load('supplier');

        return new SupplierPaymentResource($supplierPayment);
    }

    public function destroy(SupplierPayment $supplierPayment)
    {
        $this->supplierPaymentService->delete($supplierPayment);

        return response()->json([
            'message' => 'Supplier payment deleted successfully.',
        ]);
    }
}
