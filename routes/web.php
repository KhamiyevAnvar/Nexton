<?php


use App\Http\Controllers\ProductDetailsController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\Site\AuthController;
use App\Http\Controllers\Site\BasketController;
use App\Http\Controllers\Site\CheckoutController;
use App\Http\Controllers\Site\HomeController;
use App\Http\Controllers\Site\ProductController;
use App\Http\Controllers\User\InfoController;
use App\Http\Controllers\User\OrderController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Stichoza\GoogleTranslate\GoogleTranslate;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/




Route::group(['prefix' => '{language?}'], function () {

    Route::get('/', [HomeController::class, "index"])->name("home");

    // products
    Route::get('/products', [ProductController::class, "index"])->name("products");

    Route::get('/product/{id}/{colorId}', [ProductController::class, "detail"])->name("product-detail");

    // about
    Route::get('/about', [HomeController::class, "about"])->name("about");

    // basket
    Route::get('/basket', [BasketController::class, "index"])->name("basket");
    Route::get('/basket/{id}', [BasketController::class, "delete"])->name("basketDelete");

    //guest
    Route::group(["middleware" =>  "guest"], function () {
        Route::get('/login', [AuthController::class, "loginPage"])->name("loginPage");
        Route::post('/login', [AuthController::class, "login"])->name("login");

        Route::get('/registration', [AuthController::class, "registrationPage"])->name("registrationPage");
        Route::post('/registration', [AuthController::class, "registration"])->name("registration");

        Route::get('/register', [RegisterController::class, "registerPage"])->name("registerPage");
    });


    Route::group(["middleware" =>  "auth"], function () {
        //auth
        Route::get('/logout', [AuthController::class, "logout"])->name("logout");

        //checkout
        Route::get('/checkout/{id}', [CheckoutController::class, "index"])->name("checkout");
        Route::get('/checkout', [CheckoutController::class, "store"])->name("checkoutOrder");

        Route::group(["prefix" =>  "/user", "as" => "user."], function () {
            Route::group(["prefix" =>  "/info", "as" => "info."], function () {
                Route::get('/', [InfoController::class, "index"])->name("index");
                Route::post('/update', [InfoController::class, "update"])->name("update");
            });

            Route::group(["prefix" =>  "/order", "as" => "order."], function () {
                Route::get('/', [OrderController::class, "index"])->name("index");
                Route::get('/{id}', [OrderController::class, "detail"])->name("detail");
                // Route::post('/update', [InfoController::class, "update"])->name("update");
            });
        });
    });
});









// basket add
// Route::get('/add-basket/{id}', [ProductController::class, "addBasket"])->name("addBasket-detail");