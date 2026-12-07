<?php

use App\Http\Controllers\Api\SupplierPaymentController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\BrandController;
use App\Http\Controllers\Api\CustomerController;
use App\Http\Controllers\Api\CustomerPaymentController;
use App\Http\Controllers\Api\UnitController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\PurchaseController;
use App\Http\Controllers\Api\ReportController;
use App\Http\Controllers\Api\SaleController;
use App\Http\Controllers\Api\SupplierController;

/*
|--------------------------------------------------------------------------
| HADY STORE API
|--------------------------------------------------------------------------
*/


/*
|--------------------------------------------------------------------------
| Test API
|--------------------------------------------------------------------------
*/

Route::get('/test', function () {
    return response()->json([
        'message' => 'HADY STORE API is working',
    ]);
});


/*
|--------------------------------------------------------------------------
| Authentication
|--------------------------------------------------------------------------
*/


/*
|--------------------------------------------------------------------------
| Register
|--------------------------------------------------------------------------
*/

// POST /api/register
Route::post('/register', [AuthController::class, 'register']);


/*
|--------------------------------------------------------------------------
| Login
|--------------------------------------------------------------------------
*/

// POST /api/login
Route::post('/login', [AuthController::class, 'login']);


/*
|--------------------------------------------------------------------------
| Protected Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Authentication - Protected
    |--------------------------------------------------------------------------
    */

    // POST /api/logout
    Route::post('/logout', [AuthController::class, 'logout']);

    // GET /api/user
    Route::get('/user', function (Request $request) {
        return response()->json([
            'user' => $request->user(),
        ]);
    });


    /*
    |--------------------------------------------------------------------------
    | Categories
    |--------------------------------------------------------------------------
    */

    Route::apiResource('categories', CategoryController::class)
        ->names('api.categories');


    /*
    |--------------------------------------------------------------------------
    | Brands
    |--------------------------------------------------------------------------
    */

    Route::apiResource('brands', BrandController::class)
        ->names('api.brands');


    /*
    |--------------------------------------------------------------------------
    | Units
    |--------------------------------------------------------------------------
    */

    Route::apiResource('units', UnitController::class)
        ->names('api.units');


    /*
    |--------------------------------------------------------------------------
    | Products
    |--------------------------------------------------------------------------
    */

    Route::apiResource('products', ProductController::class)
        ->names('api.products');


    /*
    |--------------------------------------------------------------------------
    | Suppliers
    |--------------------------------------------------------------------------
    */

    Route::apiResource('suppliers', SupplierController::class)
        ->names('api.suppliers');


    /*
    |--------------------------------------------------------------------------
    | Purchases
    |--------------------------------------------------------------------------
    */

    Route::apiResource('purchases', PurchaseController::class)
        ->names('api.purchases');


    /*
    |--------------------------------------------------------------------------
    | Sales
    |--------------------------------------------------------------------------
    */

    Route::apiResource('sales', SaleController::class)
        ->names('api.sales');


    /*
    |--------------------------------------------------------------------------
    | Customers
    |--------------------------------------------------------------------------
    */

    Route::apiResource('customers', CustomerController::class)
        ->names('api.customers');


    /*
    |--------------------------------------------------------------------------
    | Customer Payments
    |--------------------------------------------------------------------------
    */

    Route::apiResource('customer-payments', CustomerPaymentController::class)
        ->names('api.customer-payments');


    /*
    |--------------------------------------------------------------------------
    | Supplier Payments
    |--------------------------------------------------------------------------
    */

    Route::apiResource('supplier-payments', SupplierPaymentController::class)
        ->names('api.supplier-payments');


    /*
    |--------------------------------------------------------------------------
    | Reports
    |--------------------------------------------------------------------------
    */

    Route::get('reports/summary', [ReportController::class, 'index'])
        ->name('api.reports.summary');


    /*
    |--------------------------------------------------------------------------
    | Backups
    |--------------------------------------------------------------------------
    */

});
