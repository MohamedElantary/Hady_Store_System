<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCustomerPaymentRequest;
use App\Http\Requests\UpdateCustomerPaymentRequest;
use App\Http\Resources\CustomerPaymentResource;
use App\Models\CustomerPayment;
use App\Services\CustomerPaymentService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CustomerPaymentController extends Controller
{
    public function __construct(
        protected CustomerPaymentService $customerPaymentService
    ) {
    }

    public function index(): AnonymousResourceCollection
    {
        $customerPayments = $this->customerPaymentService->paginate();

        $customerPayments->load('customer');

        return CustomerPaymentResource::collection($customerPayments);
    }

    public function store(
        StoreCustomerPaymentRequest $request
    ): CustomerPaymentResource {
        $customerPayment = $this->customerPaymentService->create(
            $request->validated()
        );

        $customerPayment->load('customer');

        return new CustomerPaymentResource($customerPayment);
    }

    public function show(
        CustomerPayment $customerPayment
    ): CustomerPaymentResource {
        $customerPayment->load('customer');

        return new CustomerPaymentResource($customerPayment);
    }

    public function update(
        UpdateCustomerPaymentRequest $request,
        CustomerPayment $customerPayment
    ): CustomerPaymentResource {
        $this->customerPaymentService->update(
            $customerPayment,
            $request->validated()
        );

        $customerPayment->load('customer');

        return new CustomerPaymentResource($customerPayment);
    }

    public function destroy(CustomerPayment $customerPayment)
    {
        $this->customerPaymentService->delete($customerPayment);

        return response()->json([
            'message' => 'Customer payment deleted successfully.',
        ]);
    }
}
