<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Basket;
use App\Models\ProductDetail;
use Illuminate\Http\Request;

class BasketController extends Controller
{
    public  function index()
    {

        if (!auth()->check()) {
            return redirect()->route('products');
        }

        // $baskets = [];
        $isLoggedIn = auth()->check();

        if ($isLoggedIn) {
            $baskets = Basket::query()
                ->where("user_id", auth()->id())
                ->with('productDetail.products')
                ->with('productDetail.productImages')
                ->with('productDetail.productSize')
                ->get();
        }
        // return $baskets;
        $totalPrice = 0;
        foreach ($baskets as $basket) {
            if ($basket->productDetail->discount > 0) {
                $totalPrice = $totalPrice + ($basket->quantity * ($basket->productDetail->price * (100 - $basket->productDetail->discount) / 100));
            } else {
                $totalPrice = $totalPrice + ($basket->quantity * $basket->productDetail->price);
            }
        }

        // return $baskets;
        return view('site.basket.index', compact('baskets', 'isLoggedIn', 'totalPrice'));
    }

    public  function delete($locale, $id)
    {
        // return $id;
        Basket::query()
            ->where('id', $id)
            ->delete();

        return  back()->with('success', 'Mehsul sebetden silindi');
    }

    // only products main page
    //api
    public function basketAddStore(Request $request)
    {

        $requestAll = $request->all();
        $basketUserId =  $requestAll['userId'];
        $basketProductId = $requestAll['productId'];
        $message = '';
        $errorMessage = false;

        $basket = Basket::query()
            ->select('product_detail_id', 'quantity', 'user_id')
            ->where("user_id",  $basketUserId)
            ->get();

        // return   $basket;
        $isFound = false;
        if ($basket) {
            foreach ($basket as $basketItem) {

                if ($basketItem['product_detail_id'] ==  $basketProductId) {

                    $productDetail = ProductDetail::query()
                        ->where('id', $basketProductId)
                        ->first();

                    $basket =   Basket::query()
                        ->where('product_detail_id', $basketProductId)
                        ->where("user_id",  $basketUserId)
                        ->first();

                    if (($productDetail->quantity - $basket->quantity) <= 0) {
                        $message = 'Stokda yoxdu';
                        // $message =  $basket->quantity;
                        $isFound = true;
                        $errorMessage = true;
                        break;
                    } else {
                        Basket::query()
                            ->where('product_detail_id', $basketProductId)
                            ->update([
                                'quantity' =>  $basketItem->quantity + 1,
                            ]);
                        $message = 'Məhsul səbətə əlavə olundu';
                        $isFound = true;
                        break;
                    }
                }
            }
        }

        $otherCount = 0;
        if (!$isFound) {
            Basket::query()
                ->create([
                    'product_detail_id' => (int)$basketProductId,
                    'user_id' => $basketUserId,
                    'quantity' =>  1,
                ]);
            $message = 'Məhsul səbətə əlavə olundu';
            $otherCount = 1;
        }



        return response([
            'message' => $message,
            'errorMessage' =>  $errorMessage,
            'count' => $basket->count() +   $otherCount,
        ], 200);
    }

    //api
    public function basketDeleteStore(Request $request)
    {

        $requestAll = $request->all();
        $basketUserId =  $requestAll['userId'];
        $basketProductId = $requestAll['productId'];
        $message = '';
        $errorMessage = false;

        $basket = Basket::query()
            ->select('product_detail_id', 'quantity', 'user_id')
            ->where("user_id",  $basketUserId)
            ->get();

        // $isFound = false;
        if ($basket) {
            foreach ($basket as $basketItem) {

                if ($basketItem['product_detail_id'] ==  $basketProductId) {

                    $productDetail = ProductDetail::query()
                        ->where('id', $basketProductId)
                        ->first();

                    $basket =   Basket::query()
                        ->where('product_detail_id', $basketProductId)
                        ->where("user_id",  $basketUserId)
                        ->first();

                    if ($basket->quantity > 1) {

                        Basket::query()
                            ->where('product_detail_id', $basketProductId)
                            ->update([
                                'quantity' =>  $basketItem->quantity - 1,
                            ]);
                        $message = 'Məhsul cixildi';
                        // $isFound = true;
                        break;
                    }
                }
            }
        }

        // $otherCount = 0;
        // if (!$isFound) {
        //     Basket::query()
        //         ->create([
        //             'product_detail_id' => (int)$basketProductId,
        //             'user_id' => $basketUserId,
        //             'quantity' =>  1,
        //         ]);
        //     $message = 'Məhsul səbətə əlavə olundu';
        //     // $otherCount = 1;
        // }



        return response([
            'message' => $message,
            'errorMessage' =>  $errorMessage,
            'count' => $basket->count(),
        ], 200);
    }

    //api
    public function addHeadBasketCount(Request $request)
    {
        $requestAll = $request->all();
        $basketUserId =  $requestAll['userId'];

        $basket = Basket::query()
            ->select('user_id')
            ->where("user_id",  $basketUserId)
            ->get();


        return response([
            'count' => $basket->count(),
        ], 200);
    }
}
