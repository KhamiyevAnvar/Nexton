<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Http\Requests\Site\Checkout\CheckoutRequest;
use App\Models\Basket;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ProductDetail;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    public function index($locale, $id)
    {
        // return request();
        $products = Basket::query()
            ->with('productDetail.products')
            ->with('productDetail.productSize')
            ->with('productDetail.productImages')
            ->where('user_id', $id)
            ->get();

        // return $products;

        if (count($products) < 1) {
            return back()->with('success', "Məhsul əlavə edin");
        }

        $user = User::query()
            ->where('id', $id)
            ->with("address")
            ->first();


        return view('site.checkout.index', compact("products", "user"));
    }

    public function store(CheckoutRequest $request)
    {
        // check product count

        $orders = Basket::query()
            ->where("user_id", auth()->id())
            ->get();


        foreach ($orders as $order) {

            $productDetail = ProductDetail::query()
                ->where('id', $order->product_detail_id)
                ->first();

            if (($productDetail->quantity - $order->count) < 0) {
                $productDetail = ProductDetail::query()
                    ->where('id', $order->product_detail_id)
                    ->with('products')
                    ->first();

                return back()->with('error',  $productDetail->products->name . ' mehsulu bitib');
            }
        };

        // return to_route('basket', app()->getLocale())->with('success', 'Sifaris ugurla tamamlandi');
        // Get the current timestamp
        $currentTimestamp = Carbon::now();

        $phone = (int)substr($request->phone, 1);

        $orderMain = Order::query()
            ->create([
                'user_id' => auth()->id(),
                'name' => $request->firstname,
                'surname' => $request->lastname,
                'phone' => $phone,
                'email' => $request->email,
                'address_first' => $request->addressFirst,
                'apt' => $request->apt,
                'address_second' => $request->addressFirst,
                'city' => $request->city,
                'country' => $request->country,
                'state' => $request->state,
                'postal_code' => $request->postalCode,
                'status' => 1
            ]);


        // $orders = Basket::query()
        //     ->where("user_id", auth()->id())
        //     ->get();

        $createOrders = [];

        foreach ($orders as $order) {
            $createOrders[] = [
                'user_id' => $order->user_id,
                'order_id' =>  $orderMain->id,
                'product_detail_id' => $order->product_detail_id,
                'quantity' =>  $order->quantity,
                'created_at' => $currentTimestamp,
                'updated_at' => $currentTimestamp,
            ];


            $productDetail = ProductDetail::query()
                ->where('id', $order->product_detail_id)
                ->where('quantity', '>', 0)
                ->decrement('quantity', $order->quantity);

            if ($productDetail == null) {
                $productDetail = ProductDetail::query()
                    ->where('id', $order->product_detail_id)
                    ->with('products');
                return back()->with('error', $productDetail->products->name . ' stokda azdi');
            }
        };

        OrderItem::insert(
            $createOrders
        );

        Basket::query()
            ->where("user_id", auth()->id())
            ->delete();

        return to_route('basket', app()->getLocale())->with('success', 'Sifaris ugurla tamamlandi');
    }
}
