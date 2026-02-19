<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\Product\CreateRequest;
use App\Http\Requests\Dashboard\Product\EditRequest;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductDetail;
use App\Models\ProductDetailPhoto;
use Illuminate\Http\Request;
use App\SelectData\ProductStatus;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables as DataTablesDataTables;
use Yajra\DataTables\Facades\DataTables;

class ProductController extends Controller
{

    public function index()
    {

        $products = Product::query()->orderByDesc("id")->get();

        return view('dashboard.product.index', compact('products'));
    }

    // datatables
    public  function productData()
    {
        $products = Product::query()
            ->with('productDetail')
            ->select('products.*')
            ->orderByDesc('id');
        // ->with('productDetail')
        // ->sum('quantity');
        // return  $products;
        // $productDetailQunatity= {}

        // $totalQuantity = Order::find(1)->orderItems()->sum('quantity');

        return DataTables::eloquent($products)
            ->addIndexColumn()
            // ->addColumn('id', function ($row) {
            //     return '<span class="text-dark font-weight-bold">' . $row->id . '</span>';
            // })
            ->addColumn('name', function ($row) {
                $name =  '<div class="d-flex align-items-center"> <div class="">  <a href="' . route('admin.products.edit', $row->id) . '"  class="text-gray-800 text-hover-primary fs-5 fw-bold"  data-kt-ecommerce-product-filter="product_name">' . $row->name . '</a>   </div></div>';
                return $name;
            })
            ->addColumn('body', function ($row) {
                $body = '<div class="" style="overflowX: scrool">' . $row->body . '</div>';
                return   $body;
            })
            ->addColumn('quantity', function ($row) {
                $totalQuantity = $row->productDetail->sum('quantity');
                return '<span class="fw-bold text-center   " style="display:block;">' . $totalQuantity . '</span>';
            })
            ->addColumn('star', function ($row) {
                $starRow = '';
                for ($i = 0; $i < 5; $i++) {
                    $starRow =  $starRow . '<div class="rating-label  checked"> <i class="ki-duotone ki-star fs-6"></i>  </div>';
                }

                $star = ' <div class="rating justify-content-center">' . $starRow  . '</div>';
                return  $star;
            })
            ->addColumn('action', function ($row) {
                $actionBtn = '<a href="' . route('admin.products.edit', $row->id) . '" style="display: flex; justify-content:center;" class="btn btn-sm btn-light btn-flex btn-center btn-active-light-primary" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">Edit </a> <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-125px py-4"   data-kt-menu="true">  <div class="menu-item px-3">   <a href="' . route('admin.products.edit', $row->id) . '"  class="menu-link px-3">Edit</a>   </div>   <div class="menu-item px-3"> <a href="{{' . route('admin.products.delete', $row->id) . ' }}"  class="menu-link px-3" style="display: flex; ">Delete</a></div> </div>' .
                    '<a href="' . route('admin.products.delete', $row->id) . '" style="display: flex; justify-content:center; margin-top:5px;" class="btn btn-sm btn-light btn-flex btn-center btn-active-light-primary" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">Delete </a> <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-125px py-4"   data-kt-menu="true">  <div class="menu-item px-3">   <a href="' . route('admin.products.edit', $row->id) . '"  class="menu-link px-3">Edit</a>   </div>   <div class="menu-item px-3"> <a href="{{' . route('admin.products.delete', $row->id) . ' }}"  class="menu-link px-3" style="display: flex; ">Delete</a></div> </div>';
                return  $actionBtn;
            })
            ->rawColumns(['name', 'body', 'quantity', 'star', 'action'])
            ->toJson();



        //  if do not use design
        // ->addColumns([
        //     'id',
        //     'name',
        //     'body'
        // ])

        // old  DataTables code
        // return DataTables::of($products)
        //     ->addIndexColumn()
        //     ->addColumn('action', function ($row) {
        //         $actionBtn = '<a href="#" class="btn btn-sm btn-light btn-flex btn-center btn-active-light-primary" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">Actions <i class="ki-duotone ki-down fs-5 ms-1"></i></a> <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-125px py-4"   data-kt-menu="true">  <div class="menu-item px-3">   <a href="' . route('admin.products.edit', $row->id) . '"  class="menu-link px-3">Edit</a>   </div>   <div class="menu-item px-3"> <a href="{{' . route('admin.products.delete', $row->id) . ' }}"  class="menu-link px-3" style="display: flex; ">Delete</a></div> </div>';
        //         return  $actionBtn;
        //     })
        //     ->rawColumns(['action', 'action2'])
        //     ->toJson();
    }

    public function create()
    {

        return view('dashboard.product.create');
    }


    public function store(CreateRequest $request)
    {

        try {
            DB::beginTransaction();

            Product::query()->create([
                'name' => $request->product_name,
                'body' => $request->product_description,
            ]);

            DB::commit();

            return to_route("admin.products.createPage")->with("success", "Ugurla elave olundu");
        } catch (\Exception $e) {
            //throw $th;
            DB::rollBack();

            // return back()->with('err', $e->getMessage());
        }
    }

    public function edit($id)
    {
        $product = Product::query()->where("id", $id)->first();

        if ($product == null) {
            return to_route("admin.products.index");
        }

        return view('dashboard.product.edit', compact("product"));
    }

    public function update(EditRequest $request, $id)
    {

        try {
            DB::beginTransaction();

            Product::query()->where("id", $id)->update([
                'name' => $request->product_name,
                'body' => $request->product_description,
            ]);

            DB::commit();

            return to_route('admin.products.index')->with("success", "Mehsul ugurla yenilendi");
        } catch (\Exception $e) {
            //throw $th;
            DB::rollBack();

            // return back()->with('err', $e->getMessage());
        }
    }

    public function delete($id)
    {
        try {
            DB::beginTransaction();

            $product = Product::query()->where("id", $id)->first();
            // $products = Product::query()->get();
            if ($product == null) {
                return back();
            }

            Product::query()->where("id", $id)->delete();

            DB::commit();

            return redirect()->back()->with("success", "Mehsul silindi");;
        } catch (\Exception $e) {
            //throw $th;
            DB::rollBack();

            // return back()->with('err', $e->getMessage());
        }
    }


    // private function savePhotos(Request $request, $productDetailId): void
    // {
    //     $year = date("Y");
    //     $month = date("m");
    //     $day = date("d");

    //     // $insertPhoto = [];

    //     foreach ($request->product_media as $photo) {

    //         $filename = uniqid() . "." . $photo->extension(); //image new name

    //         $filenameWithUpload = "/storage/products/$year/$month/$day/$filename"; //image location

    //         $photo->storeAs("/public/products/$year/$month/$day", $filename); //image save location

    //         // $insertPhoto[] = $filenameWithUpload;
    //         ProductDetailPhoto::query()
    //             ->create([
    //                 'product_detail_id' => $productDetailId,
    //                 'photo' => $filenameWithUpload
    //             ]);
    //     }

    //     // Advertisement_photo::query()
    //     //     ->insert($insertPhoto);
    // }
}
