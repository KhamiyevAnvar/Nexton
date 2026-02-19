<?php

use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Site\BasketController;
use App\Http\Controllers\Site\ProductController;
use App\Models\Basket;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Route::get('/basketLength/{id}', [ProductController::class, 'getBasketData'])->name("getBasketData");



Route::post('/send-product-data', [ProductController::class, 'sendProductDataBasket'])->name("sendProductDataBasket");

// only localStorage
// if you login after add to basket work this api   
Route::post('/basket/store', [BasketController::class, 'basketAddStore'])->name("basketAddStore");

// if you login after delete to basket work this api   
Route::post('/basket/delete/store', [BasketController::class, 'basketDeleteStore'])->name("basketDeleteStore");

// Header add basket count api
Route::post('/basket/count', [BasketController::class, 'addHeadBasketCount'])->name("addHeadBasketCount");


// detail page api

Route::post('/getProductDetail', [ProductController::class, "getProductDetail"]);


Route::post('/basketProductDetailAddStore', [ProductController::class, "basketProductDetailAddStore"]);

// dataTable products
Route::get('/productData', [AdminProductController::class, "productData"])->name("productData");
