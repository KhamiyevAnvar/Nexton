<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use App\SelectData\ProductStatus;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

class OrderController extends Controller
{
    public static function index(Request $request)
    {

        $user = User::query()
            ->where('id', auth()->id())
            ->first();

        $orders = Order::query()
            ->where('user_id', auth()->id())
            ->with('orderItem.productDetails.products')
            ->orderByDesc('id')
            ->get();

        foreach ($orders as $order) {
            $order['statusName'] =    ProductStatus::getOrderStatusName($order->status);

            $order['orderDate'] =   Carbon::parse($order->updated_at)->format('d-m-Y');

            foreach ($order->orderItem as $item) {
                $order['totalPrice'] = $order['totalPrice'] +   ($item->productDetails->price * $item->quantity);
                $order['productName'] = $item->productDetails->products->name;
            }
        }


        // return $orders;
        return view('user.order.index', compact('orders', 'user'));
    }

    public static function detail(Request $request, $locale, $id)
    {
        // return $currentUrl = substr(request()->path(), 2);
        $user = User::query()
            ->where('id', auth()->id())
            ->first();

        $orderItems = OrderItem::query()
            ->where('order_id', $id)
            ->with('productDetails.products')
            ->with('productDetails.productImages')
            ->with('productDetails.productSize')
            ->get();

        $totalPrice = 0;
        foreach ($orderItems as $item) {
            $totalPrice = $totalPrice  + ($item->productDetails->price * $item->quantity);
        }



        // return $totalPrice;
        return view('user.order.detail', compact('orderItems', 'user', 'totalPrice'));
    }
}
