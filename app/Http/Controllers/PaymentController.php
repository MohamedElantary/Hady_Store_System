<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Sale;
use App\Models\Product;
use App\Services\PaymobService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    public function __construct(
        protected PaymobService $paymobService
    ) {
    }


    /*
    |--------------------------------------------------------------------------
    | Start Payment
    |--------------------------------------------------------------------------
    */

    public function pay(Sale $sale)
    {
        /*
        |--------------------------------------------------------------------------
        | Prevent Paying Already Paid Sale
        |--------------------------------------------------------------------------
        */

        abort_if(
            $sale->payment_status === 'paid',
            403,
            'This sale has already been paid.'
        );


        /*
        |--------------------------------------------------------------------------
        | Load Customer
        |--------------------------------------------------------------------------
        */

        $sale->load('customer');


        /*
        |--------------------------------------------------------------------------
        | Create Paymob Payment
        |--------------------------------------------------------------------------
        */

        $paymentUrl = $this->paymobService->pay($sale);


        /*
        |--------------------------------------------------------------------------
        | Redirect To Paymob
        |--------------------------------------------------------------------------
        */

        return redirect()->away($paymentUrl);
    }


    /*
    |--------------------------------------------------------------------------
    | Callback
    |--------------------------------------------------------------------------
    */

    public function callback()
    {
        return redirect()
            ->route('sales.index')
            ->with(
                'success',
                'Payment process completed. Your payment is being verified.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | Webhook
    |--------------------------------------------------------------------------
    */

    public function webhook(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | Get Request Data
        |--------------------------------------------------------------------------
        */

        $data = $request->all();


        /*
        |--------------------------------------------------------------------------
        | Get HMAC
        |--------------------------------------------------------------------------
        */

        $receivedHmac = $request->query('hmac');


        /*
        |--------------------------------------------------------------------------
        | Get Paymob HMAC Secret
        |--------------------------------------------------------------------------
        */

        $hmacSecret = config(
            'services.paymob.hmac_secret'
        );


        /*
        |--------------------------------------------------------------------------
        | Check HMAC
        |--------------------------------------------------------------------------
        */

        if (
            !$receivedHmac ||
            !$this->verifyHmac($data, $receivedHmac, $hmacSecret)
        ) {

            return response()->json([
                'error' => 'Invalid HMAC',
            ], 403);
        }


        /*
        |--------------------------------------------------------------------------
        | Get Sale ID
        |--------------------------------------------------------------------------
        */
$merchantOrderId = data_get(
    $data,
    'obj.order.merchant_order_id'
);

// استخرج رقم الفاتورة من "SALE-123-1755602345"
preg_match('/^SALE-(\d+)-/', $merchantOrderId, $matches);

$saleId = $matches[1] ?? null;

        /*
        |--------------------------------------------------------------------------
        | Payment Success
        |--------------------------------------------------------------------------
        */

        $success = data_get(
            $data,
            'obj.success',
            false
        );


        /*
        |--------------------------------------------------------------------------
        | Validate Payment
        |--------------------------------------------------------------------------
        */

        if (
            !$saleId ||
            $success !== true
        ) {

            return response()->json([
                'error' => true,
            ], 400);
        }


        /*
        |--------------------------------------------------------------------------
        | Find Sale
        |--------------------------------------------------------------------------
        */

        $sale = Sale::with('items')
            ->find($saleId);


        if (!$sale) {

            return response()->json([
                'error' => 'Sale not found',
            ], 404);
        }


        /*
        |--------------------------------------------------------------------------
        | Prevent Duplicate Processing
        |--------------------------------------------------------------------------
        */

        if ($sale->payment_status === 'paid') {

            return response()->json([
                'success' => true,
                'message' => 'Payment already processed.',
            ]);
        }


        /*
        |--------------------------------------------------------------------------
        | Confirm Payment
        |--------------------------------------------------------------------------
        */

        DB::transaction(function () use ($sale, $data) {

            /*
            |--------------------------------------------------------------------------
            | Update Sale
            |--------------------------------------------------------------------------
            */

            $sale->update([

                'payment_status' => 'paid',

                'paid' => $sale->total,

                'due' => 0,

                'transaction_id' => data_get(
                    $data,
                    'obj.id'
                ),

            ]);


            /*
            |--------------------------------------------------------------------------
            | Decrease Stock
            |--------------------------------------------------------------------------
            */

            foreach ($sale->items as $item) {

                Product::findOrFail(
                    $item->product_id
                )->decrement(
                    'quantity',
                    $item->quantity
                );
            }
        });


        /*
        |--------------------------------------------------------------------------
        | Response
        |--------------------------------------------------------------------------
        */

        return response()->json([
            'success' => true,
        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | Verify Paymob HMAC
    |--------------------------------------------------------------------------
    */

    private function verifyHmac(
        array $data,
        string $receivedHmac,
        string $secret
    ): bool {

        /*
        |--------------------------------------------------------------------------
        | Paymob HMAC Fields
        |--------------------------------------------------------------------------
        */

        $obj = data_get(
            $data,
            'obj',
            []
        );


        $fields = [

            'amount_cents',
            'created_at',
            'currency',
            'error_occured',
            'has_parent_transaction',
            'id',
            'integration_id',
            'is_3d_secure',
            'is_auth',
            'is_capture',
            'is_refunded',
            'is_standalone_payment',
            'is_voided',
            'order.id',
            'owner',
            'pending',
            'source_data.pan',
            'source_data.sub_type',
            'source_data.type',
            'success',

        ];


        /*
        |--------------------------------------------------------------------------
        | Build HMAC String
        |--------------------------------------------------------------------------
        */

        $concatenated = '';


        foreach ($fields as $field) {

            $value = data_get(
                $obj,
                $field
            );


            if (is_bool($value)) {

                $value = $value
                    ? 'true'
                    : 'false';
            }


            $concatenated .= $value;
        }


        /*
        |--------------------------------------------------------------------------
        | Generate HMAC
        |--------------------------------------------------------------------------
        */

        $generatedHmac = hash_hmac(
            'sha512',
            $concatenated,
            $secret
        );


        /*
        |--------------------------------------------------------------------------
        | Compare HMACs
        |--------------------------------------------------------------------------
        */

        return hash_equals(
            $generatedHmac,
            $receivedHmac
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Success
    |--------------------------------------------------------------------------
    */

    public function success(Request $request)
    {
        return response()->json([

            'message' => 'Payment Success',

            'data' => $request->all(),

        ]);
    }
}
