<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function productsView()
    {
        return view("dashboard.reports.view");
    }



    public function sales()
    {


        $orders = Order::query()
            ->selectRaw('DATE(created_at) as order_date, COUNT(*) as order_count')
            ->groupBy(DB::raw('DATE(created_at)'))
            ->get();


        $orderItems = OrderItem::query()
            ->selectRaw('DATE(created_at) as order_date, COUNT(*) as product_count ')
            ->groupBy(DB::raw('DATE(created_at)'))
            ->get();

        foreach ($orders as $order) {

            foreach ($orderItems as $orderItem) {
                if ($order->order_date == $orderItem->order_date) {
                    $order->product_count = $orderItem->product_count;
                }
            }
        }




        return $orderItems;

        return view("dashboard.reports.sales");
    }

    public function customerOrders()
    {
        return view("dashboard.reports.customerOrders");
    }
}
