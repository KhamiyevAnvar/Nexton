<?php

use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ProductDetailController;
use App\Http\Controllers\Admin\ReportController;
use App\Models\ProductDetail;
use Illuminate\Support\Facades\Route;




// dashboard
Route::group(["prefix" =>  "/products", "as" => "products."], function () {
   // Route::controller(ProductController::class)->group(function() {
   //    Route::get('/listing', "index")->name("index");


   //    Route::get('/productData', "productData")->name("productData");

   //    Route::get('/create', "create")->name("createPage");
   //    Route::post('/create', "store")->name("create");


   //    Route::get('/edit/{id}', "edit")->name("edit");
   //    Route::post('/edit/{id}', "update")->name("update");

   //    Route::get('/delete/{id}', "delete")->name("delete");
   // });
   Route::get('/listing', [ProductController::class, "index"])->name("index");


   Route::get('/productData', [ProductController::class, "productData"])->name("productData");

   Route::get('/create', [ProductController::class, "create"])->name("createPage");
   Route::post('/create', [ProductController::class, "store"])->name("create");


   Route::get('/edit/{id}', [ProductController::class, "edit"])->name("edit");
   Route::post('/edit/{id}', [ProductController::class, "update"])->name("update");

   Route::get('/delete/{id}', [ProductController::class, "delete"])->name("delete");
});


Route::group(["prefix" =>  "/product_details", "as" => "productDetails."], function () {
   Route::get('/listing', [ProductDetailController::class, "index"])->name("index");

   Route::get('/productDetailsData', [ProductDetailController::class, "productDetailsData"])->name("productDetailsData");

   Route::get('/create', [ProductDetailController::class, "create"])->name("createPage");
   Route::post('/create', [ProductDetailController::class, "store"])->name("create");


   Route::get('/edit/{id}', [ProductDetailController::class, "edit"])->name("edit");
   Route::post('/edit/{id}', [ProductDetailController::class, "update"])->name("update");

   Route::get('/delete/{id}', [ProductDetailController::class, "delete"])->name("delete");
});

Route::group(["prefix" =>  "/sales", "as" => "sales."], function () {
   Route::get('/listing', [OrderController::class, "index"])->name("index");

   //datatables order
   Route::get('/ordersData', [OrderController::class, "ordersData"])->name("ordersData");

   Route::get('/detail/{id}', [OrderController::class, "detail"])->name("detail");

   Route::get('/edit', [OrderController::class, "edit"])->name("editPage");
   // Route::post('/edit', [OrderController::class, "update"])->name("update");

   Route::get('/delete/{id}', [OrderController::class, "delete"])->name("delete");
});

Route::group(["prefix" =>  "/customers", "as" => "customers."], function () {
   Route::get('/listing', [CustomerController::class, "index"])->name("index");

   //datatables
   Route::get('/customersData', [CustomerController::class, "customersData"])->name("customersData");

   //datatables order
   Route::get('/ordersData/{id}', [CustomerController::class, "ordersData"])->name("ordersData");

   Route::get('/view/{id}', [CustomerController::class, "edit"])->name("edit");
   Route::get('/delete/{id}', [CustomerController::class, "delete"])->name("delete");
});

Route::group(["prefix" =>  "/reports", "as" => "reports."], function () {
   Route::get('/view', [ReportController::class, "productsView"])->name("productsView");

   Route::get('/sales', [ReportController::class, "sales"])->name("sales");

   Route::get('/customer-orders', [ReportController::class, "customerOrders"])->name("customerOrders");
});
