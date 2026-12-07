<?php

namespace App\Services;

use App\Models\Sale;
use Illuminate\Support\Facades\Http;

class PaymobService
{
    /*
    |--------------------------------------------------------------------------
    | Authentication
    |--------------------------------------------------------------------------
    */

    public function authenticate(): string
    {
        $response = Http::post(
            'https://accept.paymob.com/api/auth/tokens',
            [
                'api_key' => config('services.paymob.api_key'),
            ]
        );

        $response->throw();

        return $response->json('token');
    }


    /*
    |--------------------------------------------------------------------------
    | Create Paymob Order
    |--------------------------------------------------------------------------
    */

    public function createOrder(
        float $amount,
        int $saleId
    ): array {

        $token = $this->authenticate();

        $response = Http::post(
            'https://accept.paymob.com/api/ecommerce/orders',
            [
                'auth_token' => $token,

                'delivery_needed' => false,

                'amount_cents' => (int) round(
                    $amount * 100
                ),

                'currency' => 'EGP',

                /*
                |--------------------------------------------------------------------------
                | Unique Merchant Order ID
                |--------------------------------------------------------------------------
                */

                'merchant_order_id' =>
                    'SALE-' . $saleId . '-' . time(),

                'items' => [],
            ]
        );

        $response->throw();

        return $response->json();
    }


    /*
    |--------------------------------------------------------------------------
    | Generate Payment Key
    |--------------------------------------------------------------------------
    */

    public function generatePaymentKey(
        Sale $sale
    ): array {

        $token = $this->authenticate();

        $order = $this->createOrder(
            (float) $sale->total,
            $sale->id
        );

        $response = Http::post(
            'https://accept.paymob.com/api/acceptance/payment_keys',
            [
                'auth_token' => $token,

                'amount_cents' => (int) round(
                    $sale->total * 100
                ),

                'expiration' => 3600,

                'order_id' => $order['id'],

                'billing_data' => [

                    'first_name' =>
                        $sale->customer?->name
                        ?? 'Customer',

                    'last_name' => 'Customer',

                    'email' =>
                        $sale->customer?->email
                        ?? 'customer@example.com',

                    'phone_number' =>
                        $sale->customer?->phone
                        ?? '+201000000000',

                    'apartment' => 'NA',

                    'floor' => 'NA',

                    'street' => 'NA',

                    'building' => 'NA',

                    'shipping_method' => 'NA',

                    'postal_code' => '12345',

                    'city' => 'Cairo',

                    'country' => 'EG',

                    'state' => 'Cairo',
                ],

                'currency' => 'EGP',

                'integration_id' => (int) config(
                    'services.paymob.integration_id'
                ),
            ]
        );

        $response->throw();

        return $response->json();
    }


    /*
    |--------------------------------------------------------------------------
    | Get Payment URL
    |--------------------------------------------------------------------------
    */

    public function getPaymentUrl(
        Sale $sale
    ): string {

        $paymentKey = $this->generatePaymentKey(
            $sale
        );

        return 'https://accept.paymob.com/api/acceptance/iframes/'
            . config('services.paymob.iframe_id')
            . '?payment_token='
            . $paymentKey['token'];
    }


    /*
    |--------------------------------------------------------------------------
    | Pay
    |--------------------------------------------------------------------------
    */

    public function pay(
        Sale $sale
    ): string {

        return $this->getPaymentUrl(
            $sale
        );
    }
}
