<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\SelectData\ProductStatus;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class OrderController extends Controller
{

    public function index()
    {

        return view("dashboard.sales.listing");
    }


    // datatables order
    // public  function ordersData()
    // {

    //     $orders = Order::query()
    //         ->with('orderItem.productDetails')
    //         ->with('users');


    //     return DataTables::eloquent($orders)
    //         ->addIndexColumn()
    //         ->addColumn('id', function ($row) {
    //             return '<span  class="text-gray-800  fw-bold"> ' . "#" . $row->id . '  </span>';
    //         })
    //         ->addColumn('customer', function ($row) {
    //             $photo = '';

    //             if ($row->users->photo) {
    //                 $photo = $row->users->photo;
    //             }

    //             $customer =  '<div class="d-flex align-items-center">
    //                             <div class="symbol symbol-circle symbol-50px overflow-hidden me-3">
    //                                 <a href="' . route('admin.sales.detail', $row->id) . '">
    //                                     <div class="symbol-label fs-3 bg-light-info text-info">' . substr($row->users->firstname, 0, 1) . '</div>
    //                                 </a>
    //                             </div>

    //                             <div class="ms-5">
    //                                 <!--begin::Title-->
    //                                 <a href="' . route('admin.sales.detail', $row->id) . '"
    //                                     class="text-gray-800 text-hover-primary fs-5 fw-bold">' . $row->users->firstname . " " . $row->users->lastname . '</a>
    //                                 <!--end::Title-->
    //                             </div>
    //                         </div>';
    //             return $customer;
    //         })
    //         ->addColumn('status', function ($row) {
    //             $statusName = ProductStatus::getAdminOrderStatusName($row->status);
    //             $status = '<div data-order="' . $statusName["name"] . '" class="text-end"><div class="badge badge-light-' . $statusName["color"] . '">' . $statusName["name"] . '</div></div>';
    //             return $status;
    //         })
    //         ->addColumn('total', function ($row) {
    //             $sum = 0;
    //             foreach ($row->orderItem as $item) {
    //                 $sum = $sum + ($item->productDetails->price * $item->quantity);
    //                 # code...
    //             }
    //             $total = '<div class="text-end"><span class="fw-bold"> $' .  $sum . '</span></div>';

    //             return $total;
    //         })
    //         ->addColumn('dateAdded', function ($row) {
    //             $sqldate = Carbon::parse($row->created_at); // Parse a date string
    //             $formattedDate = $sqldate->format('d M Y');
    //             $date = ' <div data-order="2023-09-13" class="text-end"><span class="fw-bold">' . $formattedDate . '</span></div>';
    //             return  $date;
    //         })
    //         ->addColumn('dateModified', function ($row) {
    //             $sqldate = Carbon::parse($row->updated_at); // Parse a date string
    //             $formattedDate = $sqldate->format('d M Y');
    //             $date = ' <div data-order="' . $sqldate->format('Y-m-d') . '" class="text-end"><span class="fw-bold">' . $formattedDate . '</span></div>';
    //             return  $date;
    //         })
    //         ->addColumn('action', function ($row) {
    //             $actionBtn = '<div style="padding-left:10px;"><a href="' . route('admin.sales.detail', $row->id) . '"style="display: flex; justify-content:center; " class="btn  btn-sm btn-light btn-flex btn-center btn-active-light-primary" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">View</a> <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-125px py-4"   data-kt-menu="true">  <div class="menu-item px-3">   <a href="' . route('admin.products.edit', $row->id) . '"  class="menu-link px-3">Edit</a>   </div>   <div class="menu-item px-3"> <a href="{{' . route('admin.products.delete', $row->id) . ' }}"  class="menu-link px-3" style="display: flex; ">Delete</a></div> </div>'  .
    //                 '<a href="' . route('admin.sales.delete', $row->id) . '" style="display: flex; justify-content:center; margin-top:5px;" class="btn flex btn-sm btn-light btn-flex btn-center btn-active-light-primary" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">Delete</a> <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-125px py-4"   data-kt-menu="true">  <div class="menu-item px-3">   <a href="' . route('admin.products.edit', $row->id) . '"  class="menu-link px-3">Edit</a>   </div>   <div class="menu-item px-3"> <a href="{{' . route('admin.products.delete', $row->id) . ' }}"  class="menu-link px-3" style="display: flex; ">Delete</a></div> </div> </div> ';
    //             return  $actionBtn;
    //         })


    //         ->rawColumns(['id', 'customer',  'status', 'total', 'dateAdded', 'dateModified', 'action'])
    //         ->toJson(JSON_UNESCAPED_UNICODE);
    // }

    public function ordersData()
    {
        $orders = Order::query()
            ->with('orderItem.productDetails')
            ->with('users');

        return DataTables::eloquent($orders)
            ->addIndexColumn()
            ->addColumn('id', function ($row) {
                return '<span class="text-gray-800 fw-bold"> #' . e($row->id) . ' </span>';
            })
            ->addColumn('customer', function ($row) {
                $firstname = mb_convert_encoding($row->users->firstname ?? '', 'UTF-8', 'UTF-8');
                $lastname = mb_convert_encoding($row->users->lastname ?? '', 'UTF-8', 'UTF-8');
                $photo = $row->users->photo ?? '';

                $initial = e(mb_substr($firstname, 0, 1)); // Extract first letter safely

                return '<div class="d-flex align-items-center">
                        <div class="symbol symbol-circle symbol-50px overflow-hidden me-3">
                            <a href="' . route('admin.sales.detail', $row->id) . '">
                                <div class="symbol-label fs-3 bg-light-info text-info">' . $initial . '</div>
                            </a>
                        </div>
                        <div class="ms-5">
                            <a href="' . route('admin.sales.detail', $row->id) . '" 
                                class="text-gray-800 text-hover-primary fs-5 fw-bold">'
                    . e($firstname) . ' ' . e($lastname) .
                    '</a>
                        </div>
                    </div>';
            })
            ->addColumn('status', function ($row) {
                $statusName = ProductStatus::getAdminOrderStatusName($row->status);
                return '<div data-order="' . e($statusName["name"]) . '" class="text-end">
                        <div class="badge badge-light-' . e($statusName["color"]) . '">' . e($statusName["name"]) . '</div>
                    </div>';
            })
            ->addColumn('total', function ($row) {
                $sum = 0;
                foreach ($row->orderItem as $item) {
                    $sum += ($item->productDetails->price * $item->quantity);
                }
                return '<div class="text-end"><span class="fw-bold"> $' . e(number_format($sum, 2)) . '</span></div>';
            })
            ->addColumn('dateAdded', function ($row) {
                $sqldate = Carbon::parse($row->created_at);
                $formattedDate = $sqldate->format('d M Y');
                return '<div data-order="' . e($sqldate->format('Y-m-d')) . '" class="text-end">
                        <span class="fw-bold">' . e($formattedDate) . '</span>
                    </div>';
            })
            ->addColumn('dateModified', function ($row) {
                $sqldate = Carbon::parse($row->updated_at);
                $formattedDate = $sqldate->format('d M Y');
                return '<div data-order="' . e($sqldate->format('Y-m-d')) . '" class="text-end">
                        <span class="fw-bold">' . e($formattedDate) . '</span>
                    </div>';
            })
            ->addColumn('action', function ($row) {
                return '<div style="padding-left:10px;">
                        <a href="' . route('admin.sales.detail', $row->id) . '" 
                            class="btn btn-sm btn-light btn-flex btn-center btn-active-light-primary">
                            View
                        </a><br/>
                        <a href="' . route('admin.sales.delete', $row->id) . '" 
                            class="btn btn-sm btn-light btn-flex btn-center btn-active-light-primary" 
                            style="margin-top:5px;">
                            Delete
                        </a>
                    </div>';
            })
            ->rawColumns(['id', 'customer', 'status', 'total', 'dateAdded', 'dateModified', 'action'])
            ->toJson(JSON_UNESCAPED_UNICODE);
    }


    public function detail($id)
    {
        $orders = Order::query()
            ->where('id', $id)
            ->with('orderItem.productDetails.products')
            ->with('users')
            // ->sum(DB::raw('orders.orderItem.quantity * orderItem.productDetails.price'))
            ->first();
        // ->with('orderItem.productDetails');
        // 



        // return  $orders;
        return view("dashboard.sales.details", compact('orders'));
    }



    public function edit()
    {
        return view("dashboard.sales.edit");
    }


    // public function update()
    // {
    //     return redirect()->back();
    // }

    public function delete($id)
    {
        Order::query()
            ->where('id', $id)
            ->delete();

        return back()->with('success', 'Ugurla silindi');
    }
}
