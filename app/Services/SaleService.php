<?php

namespace App\Services;

use App\Models\Sale;
use App\Models\Product;
use App\Models\Customer;
use Illuminate\Support\Facades\DB;
use App\Interfaces\SaleRepositoryInterface;
use App\Interfaces\SaleItemRepositoryInterface;
use App\Traits\GeneratesNumbers;

class SaleService
{
    use GeneratesNumbers;

    public function __construct(
        protected SaleRepositoryInterface $saleRepository,
        protected SaleItemRepositoryInterface $saleItemRepository
    ) {
    }


    /*
    |--------------------------------------------------------------------------
    | Paginate
    |--------------------------------------------------------------------------
    */

    public function paginate(array $filters = [])
    {
        return $this->saleRepository->paginate($filters);
    }


    /*
    |--------------------------------------------------------------------------
    | Create Sale
    |--------------------------------------------------------------------------
    */

    public function create(array $data): Sale
    {
        return DB::transaction(function () use ($data) {

            $data['invoice_number'] = $this->generateNumber(
                'SAL',
                Sale::class,
                'invoice_number'
            );

            $subtotal = 0;


            /*
            |--------------------------------------------------------------------------
            | Validate Products
            |--------------------------------------------------------------------------
            */

            foreach ($data['items'] as $item) {

                $product = Product::findOrFail(
                    $item['product_id']
                );

                if ($item['quantity'] > $product->quantity) {

                    throw new \Exception(
                        "Insufficient stock for {$product->name}."
                    );
                }

                if (
                    $item['sale_price']
                    < $product->minimum_sale_price
                ) {

                    throw new \Exception(
                        "{$product->name} cannot be sold below the minimum sale price."
                    );
                }

                $subtotal +=
                    $item['sale_price']
                    * $item['quantity'];
            }


            $discount = $data['discount'] ?? 0;

            $total = $subtotal - $discount;


            /*
            |--------------------------------------------------------------------------
            | Payment
            |--------------------------------------------------------------------------
            */

            if (
                $data['payment_method']
                === 'online_card'
            ) {

                $paid = 0;

                $due = $total;

                $paymentStatus = 'pending';

            } else {

                $paid = $data['paid'];

                $due = $total - $paid;

                $paymentStatus = 'paid';
            }


            /*
            |--------------------------------------------------------------------------
            | Create Sale
            |--------------------------------------------------------------------------
            */

            $sale = $this->saleRepository->create([

                'customer_id' =>
                    $data['customer_id'] ?? null,

                'invoice_number' =>
                    $data['invoice_number'],

                'sale_date' =>
                    $data['sale_date'],

                'subtotal' =>
                    $subtotal,

                'discount' =>
                    $discount,

                'total' =>
                    $total,

                'paid' =>
                    $paid,

                'due' =>
                    $due,

                'payment_method' =>
                    $data['payment_method'],

                'payment_status' =>
                    $paymentStatus,

                'transaction_id' =>
                    null,

                'notes' =>
                    $data['notes'] ?? null,
            ]);


            /*
            |--------------------------------------------------------------------------
            | Create Sale Items
            |--------------------------------------------------------------------------
            */

            foreach ($data['items'] as $item) {

                $this->saleItemRepository->create([

                    'sale_id' =>
                        $sale->id,

                    'product_id' =>
                        $item['product_id'],

                    'sale_price' =>
                        $item['sale_price'],

                    'quantity' =>
                        $item['quantity'],

                    'total' =>
                        $item['sale_price']
                        * $item['quantity'],
                ]);


                /*
                |--------------------------------------------------------------------------
                | Normal Payment
                |--------------------------------------------------------------------------
                */

                if (
                    $data['payment_method']
                    !== 'online_card'
                ) {

                    Product::findOrFail(
                        $item['product_id']
                    )->decrement(
                        'quantity',
                        $item['quantity']
                    );
                }
            }


            /*
            |--------------------------------------------------------------------------
            | Customer Balance
            |--------------------------------------------------------------------------
            */

            if (
                $data['payment_method']
                !== 'online_card'
                &&
                !empty($data['customer_id'])
                &&
                $due > 0
            ) {

                Customer::findOrFail(
                    $data['customer_id']
                )->increment(
                    'balance',
                    $due
                );
            }


            return $sale;
        });
    }


    /*
    |--------------------------------------------------------------------------
    | Confirm Online Payment
    |--------------------------------------------------------------------------
    */

    public function confirmOnlinePayment(
        Sale $sale,
        array $transaction
    ): bool {

        return DB::transaction(function () use (
            $sale,
            $transaction
        ) {

            /*
            |--------------------------------------------------------------------------
            | Prevent Duplicate Processing
            |--------------------------------------------------------------------------
            */

            if (
                $sale->payment_status === 'paid'
            ) {

                return true;
            }


            /*
            |--------------------------------------------------------------------------
            | Check Success
            |--------------------------------------------------------------------------
            */

            if (
                ($transaction['success'] ?? false)
                !== true
            ) {

                return false;
            }


            /*
            |--------------------------------------------------------------------------
            | Load Items
            |--------------------------------------------------------------------------
            */

            $sale->load('items');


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


            /*
            |--------------------------------------------------------------------------
            | Update Sale
            |--------------------------------------------------------------------------
            */

            $sale->update([

                'paid' =>
                    $sale->total,

                'due' =>
                    0,

                'payment_status' =>
                    'paid',

                'transaction_id' =>
                    $transaction['id'] ?? null,
            ]);


            return true;
        });
    }


    /*
    |--------------------------------------------------------------------------
    | Update Sale
    |--------------------------------------------------------------------------
    */

    public function update(
        Sale $sale,
        array $data
    ): bool {

        return DB::transaction(function () use (
            $sale,
            $data
        ) {

            $sale->load('items');


            /*
            |--------------------------------------------------------------------------
            | Return Old Stock
            |--------------------------------------------------------------------------
            */

            foreach ($sale->items as $item) {

                Product::findOrFail(
                    $item->product_id
                )->increment(
                    'quantity',
                    $item->quantity
                );
            }


            /*
            |--------------------------------------------------------------------------
            | Remove Old Customer Debt
            |--------------------------------------------------------------------------
            */

            if (
                !empty($sale->customer_id)
                && $sale->due > 0
            ) {

                Customer::findOrFail(
                    $sale->customer_id
                )->decrement(
                    'balance',
                    $sale->due
                );
            }


            /*
            |--------------------------------------------------------------------------
            | Delete Old Items
            |--------------------------------------------------------------------------
            */

            $this->saleItemRepository
                ->deleteBySale($sale->id);


            $subtotal = 0;


            foreach ($data['items'] as $item) {

                $subtotal +=
                    $item['sale_price']
                    * $item['quantity'];
            }


            $discount = $data['discount'] ?? 0;

            $total = $subtotal - $discount;

            $paid = $data['paid'];

            $due = $total - $paid;


            /*
            |--------------------------------------------------------------------------
            | Update Sale
            |--------------------------------------------------------------------------
            */

            $this->saleRepository->update(
                $sale,
                [

                    'customer_id' =>
                        $data['customer_id'] ?? null,

                    'invoice_number' =>
                        $sale->invoice_number,

                    'sale_date' =>
                        $data['sale_date'],

                    'subtotal' =>
                        $subtotal,

                    'discount' =>
                        $discount,

                    'total' =>
                        $total,

                    'paid' =>
                        $paid,

                    'due' =>
                        $due,

                    'payment_method' =>
                        $data['payment_method'],

                    'notes' =>
                        $data['notes'] ?? null,
                ]
            );


            /*
            |--------------------------------------------------------------------------
            | Create New Items
            |--------------------------------------------------------------------------
            */

            foreach ($data['items'] as $item) {

                $this->saleItemRepository->create([

                    'sale_id' =>
                        $sale->id,

                    'product_id' =>
                        $item['product_id'],

                    'sale_price' =>
                        $item['sale_price'],

                    'quantity' =>
                        $item['quantity'],

                    'total' =>
                        $item['sale_price']
                        * $item['quantity'],
                ]);


                Product::findOrFail(
                    $item['product_id']
                )->decrement(
                    'quantity',
                    $item['quantity']
                );
            }


            /*
            |--------------------------------------------------------------------------
            | Add New Customer Debt
            |--------------------------------------------------------------------------
            */

            if (
                !empty($data['customer_id'])
                && $due > 0
            ) {

                Customer::findOrFail(
                    $data['customer_id']
                )->increment(
                    'balance',
                    $due
                );
            }


            return true;
        });
    }


    /*
    |--------------------------------------------------------------------------
    | Delete Sale
    |--------------------------------------------------------------------------
    */

    public function delete(Sale $sale): bool
    {
        return DB::transaction(function () use ($sale) {

            $sale->load('items');


            /*
            |--------------------------------------------------------------------------
            | Return Stock
            |--------------------------------------------------------------------------
            */

            foreach ($sale->items as $item) {

                Product::findOrFail(
                    $item->product_id
                )->increment(
                    'quantity',
                    $item->quantity
                );
            }


            /*
            |--------------------------------------------------------------------------
            | Remove Customer Debt
            |--------------------------------------------------------------------------
            */

            if (
                !empty($sale->customer_id)
                && $sale->due > 0
            ) {

                Customer::findOrFail(
                    $sale->customer_id
                )->decrement(
                    'balance',
                    $sale->due
                );
            }


            /*
            |--------------------------------------------------------------------------
            | Delete Items
            |--------------------------------------------------------------------------
            */

            $this->saleItemRepository
                ->deleteBySale($sale->id);


            /*
            |--------------------------------------------------------------------------
            | Delete Sale
            |--------------------------------------------------------------------------
            */

            return $this->saleRepository
                ->delete($sale);
        });
    }
}
