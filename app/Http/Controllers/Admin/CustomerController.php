<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\Customer\EditRequest;
use App\Models\Order;
use App\Models\User;
use App\SelectData\ProductStatus;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class CustomerController extends Controller
{

    public function index(Request $request)
    {
        $users = User::query()
            ->where("role", 0)
            ->orderByDesc("id")
            ->limit("10")
            ->get();
        // return ProductDetail::query()->orderByDesc("id")->limit(3)->get();;

        // return $users;

        return view("dashboard.customers.index", compact("users"));
    }

    // datatables
    public  function customersData()
    {
        $users = User::query();


        return DataTables::eloquent($users)
            ->addIndexColumn()
            ->addColumn('id', function ($row) {
                return '<span class="text-dark font-weight-bold">' . $row->id . '</span>';
            })
            ->addColumn('name', function ($row) {
                $name =  '<a href="' . route('admin.customers.edit', $row->id) . '" class="text-gray-800 text-hover-primary mb-1">
                ' . $row->firstname . " " . $row->lastname . '</a>';
                return $name;
            })
            ->addColumn('email', function ($row) {
                $email = '<a href="#" class="text-gray-600 text-hover-primary mb-1">' .  $row->email . '</a>';
                return   $email;
            })
            ->addColumn('status', function ($row) {
                $status = '<div class="badge badge-light-success">Active</div>';
                return $status;
            })
            ->addColumn('date', function ($row) {
                $sqldate = Carbon::parse($row->created_at); // Parse a date string
                $formattedDate = $sqldate->format('d M Y');
                $date = ' <span>' . $formattedDate . '</span>';
                return  $date;
            })

            ->addColumn('action', function ($row) {
                $actionBtn = '<a href="' . route('admin.customers.edit', $row->id) . '"style="display: flex; justify-content:center; " class="btn  btn-sm btn-light btn-flex btn-center btn-active-light-primary" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">Edit</a> <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-125px py-4"   data-kt-menu="true">  <div class="menu-item px-3">   <a href="' . route('admin.products.edit', $row->id) . '"  class="menu-link px-3">Edit</a>   </div>   <div class="menu-item px-3"> <a href="{{' . route('admin.products.delete', $row->id) . ' }}"  class="menu-link px-3" style="display: flex; ">Delete</a></div> </div>'  .
                    '<a href="' . route('admin.customers.delete', $row->id) . '" style="display: flex; justify-content:center; margin-top:5px;" class="btn flex btn-sm btn-light btn-flex btn-center btn-active-light-primary" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">Delete</a> <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-125px py-4"   data-kt-menu="true">  <div class="menu-item px-3">   <a href="' . route('admin.products.edit', $row->id) . '"  class="menu-link px-3">Edit</a>   </div>   <div class="menu-item px-3"> <a href="{{' . route('admin.products.delete', $row->id) . ' }}"  class="menu-link px-3" style="display: flex; ">Delete</a></div> </div>';
                return  $actionBtn;
            })
            ->rawColumns(['id', 'name', 'email',  'status', 'date', 'action'])
            ->toJson();
    }

    public function edit($id)
    {
        $user = User::query()
            ->select()
            ->where("id", $id)
            ->first();

        // return  $user;
        return view("dashboard.customers.details", compact("user"));
    }

    // datatables order
    public  function ordersData($id)
    {

        $orders = Order::query()
            ->where('user_id', $id);


        return DataTables::eloquent($orders)
            ->addIndexColumn()
            ->addColumn('id', function ($row) {
                return '<a href="" class="text-gray-600 text-hover-primary mb-1"> ' . "#" . $row->id . '  </a>';
            })
            ->addColumn('status', function ($row) {
                $statusName = ProductStatus::getAdminOrderStatusName($row->status);
                $status = '<span class="badge badge-light-' . $statusName["color"] . '">' . $statusName["name"] . '</span>';
                return $status;
            })
            ->addColumn('price', function ($row) {
                $price =  "$" . 1200;
                return $price;
            })
            ->addColumn('rewards', function ($row) {
                $rewards = 55;
                return   $rewards;
            })

            ->addColumn('date', function ($row) {
                $sqldate = Carbon::parse($row->updated_at); // Parse a date string
                $formattedDate = $sqldate->format('d M Y');
                $date = ' <span>' . $formattedDate . '</span>';
                return  $date;
            })


            ->rawColumns(['id',  'status', 'price', 'rewards', 'date'])
            ->toJson();
    }



    // public function update(EditRequest $request, $id)
    // {
    //     try {
    //         DB::beginTransaction();


    //         $user = User::query()->where("id", $id)->update([

    //             'name' => $request->product_name,
    //             'body' => $request->product_description,
    //         ]);

    //         DB::commit();

    //         return redirect()->back();
    //     } catch (\Exception $e) {
    //         //throw $th;
    //         DB::rollBack();

    //         return back()->with('err', $e->getMessage());
    //     }
    // }



    public function delete($id)
    {

        try {
            DB::beginTransaction();

            $customer = User::query()->where("id", $id)->first();
            // $products = Product::query()->get();
            if ($customer == null) {
                return redirect()->back();
            }

            User::query()->where("id", $id)->delete();

            DB::commit();

            return redirect()->back();
        } catch (\Exception $e) {
            //throw $th;
            DB::rollBack();

            return back()->with('err', $e->getMessage());
        }
    }
}
