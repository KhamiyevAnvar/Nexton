<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\ProductDetail\CreateRequest;
use App\Http\Requests\Dashboard\ProductDetail\EditRequest;
use App\Models\Category;
use App\Models\Color;
use App\Models\Material;
use App\Models\Product;
use App\Models\ProductDetail;
use App\Models\ProductDetailPhoto;
use App\Models\Size;
use App\Models\Tag;
use App\SelectData\ProductStatus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class ProductDetailController extends Controller
{
    public function index()
    {

        $products = ProductDetail::query()
            ->select([
                "id",
                "other_label",
                "quantity",
                "status",
                "barcode_number As barcode",
                "price",
                "category_id",
                "product_id"

            ])->with("products")
            ->orderByDesc("id")
            ->limit(10)
            ->get();

        // return $products;

        return view('dashboard.productDetail.index', compact('products'));

        // $productDetails = ProductDetail::query()
        //     ->with('products')
        //     ->with('productImages')
        //     ->orderByDesc("id")
        //     ->first();;
        // return $productDetails;
        // return view('dashboard.productDetail.index', compact('products', 'productDetails'));
    }

    // datatables
    public  function productDetailsData()
    {
        $productDetails = ProductDetail::query()
            ->with('products')
            ->with('productImages')
            ->orderByDesc("id");

        return DataTables::eloquent($productDetails)
            ->addIndexColumn()
            ->addColumn('img', function ($row) {
                $image = null;
                if (count($row->productImages) > 0) {
                    $image = $row->productImages[0]['photo'];
                };
                $img =  '<div class="d-flex align-items-center"> <a href="' . route('admin.productDetails.edit', $row->id) . '"class="symbol symbol-50px">  <span class="symbol-label"   style="background-image: url(' . $image . ');"></span></a></div>';
                return $img;
            })
            ->addColumn('name', function ($row) {
                $name =  '<div class="d-flex align-items-center">  <a href="' . route('admin.productDetails.edit', $row->id) . '"class="text-gray-800 text-hover-primary fs-5 fw-bold"         data-kt-ecommerce-product-filter="product_name">' . $row->products->name . '</a></div></div>';
                return $name;
            })
            ->addColumn('barcode', function ($row) {
                $barcode = '<div class="text-end pe-0">   <span class="fw-bold">' .  $row->barcode_number . '</span>  </div>';
                return   $barcode;
            })
            ->addColumn('quantity', function ($row) {
                $lowQuantity = null;
                $textWarning = "";
                if ($row->quantity < 10) {
                    $lowQuantity = '<span class="badge badge-light-warning">Low stock</span>';
                    $textWarning = " text-warning ";
                } else {
                    $lowQuantity = "";
                }
                $quantity = '<div class="text-end">' . $lowQuantity . '<span class="fw-bold ' . $textWarning . ' ms-5" >' . $row->quantity . '</span> </div>';
                return $quantity;
            })
            ->addColumn('price', function ($row) {
                $price = '<span class="fw-bold " style="display:block ; text-align:right;">' . $row->price . '</span>';
                return $price;
            })
            ->addColumn('star', function ($row) {
                $starRow = '';
                for ($i = 0; $i < 4; $i++) {
                    $starRow =  $starRow . '<div class="rating-label  checked"> <i class="ki-duotone ki-star fs-6"></i>  </div>';
                }

                $star = ' <div class="rating  " style="justify-content:right;">' . $starRow  . '</div>';
                return  $star;
            })
            ->addColumn('status', function ($row) {
                $statusName = ProductStatus::getProductDetailStatusName($row->status);
                $status = '<div class="text-end"> <div  class=" badge badge-light-' . $statusName['color'] . '">' . $statusName['name'] . '</div></div>';
                return  $status;
            })
            ->addColumn('action', function ($row) {
                $actionBtn = '<a href="' . route('admin.productDetails.edit', $row->id) . '"style="display: flex; justify-content:center; " class="btn  btn-sm btn-light btn-flex btn-center btn-active-light-primary" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">Edit</a> <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-125px py-4"   data-kt-menu="true">  <div class="menu-item px-3">   <a href="' . route('admin.products.edit', $row->id) . '"  class="menu-link px-3">Edit</a>   </div>   <div class="menu-item px-3"> <a href="{{' . route('admin.products.delete', $row->id) . ' }}"  class="menu-link px-3" style="display: flex; ">Delete</a></div> </div>'  .
                    '<a href="' . route('admin.productDetails.delete', $row->id) . '" style="display: flex; justify-content:center; margin-top:5px;" class="btn flex btn-sm btn-light btn-flex btn-center btn-active-light-primary" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">Delete</a> <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-125px py-4"   data-kt-menu="true">  <div class="menu-item px-3">   <a href="' . route('admin.products.edit', $row->id) . '"  class="menu-link px-3">Edit</a>   </div>   <div class="menu-item px-3"> <a href="{{' . route('admin.products.delete', $row->id) . ' }}"  class="menu-link px-3" style="display: flex; ">Delete</a></div> </div>';
                return  $actionBtn;
            })
            ->rawColumns(['img', 'name', 'barcode', 'quantity', 'price', 'star', 'status',  'action'])
            ->toJson();
    }

    function generateUniqueNumber()
    {
        do {
            // Generate a random 7-digit number
            $randomNumber = rand(1000000, 9999999);
        } while (ProductDetail::query()->where('discount', $randomNumber)->exists()); // Check if it exists in your table

        return $randomNumber;
    }

    public function create()
    {
        $categories = Cache::remember('categories_select', 3600, function () {
            return Category::query()->orderByDesc("id")->get();
        });

        $sizes = Cache::remember('sizes_select', 3600, function () {
            return Size::query()->orderByDesc("id")->get();
        });

        $materials = Cache::remember('materials_select', 3600, function () {
            return Material::query()->orderByDesc("id")->get();
        });

        $colors = Cache::remember('colors_select', 3600, function () {
            return Color::query()->orderByDesc("id")->get();
        });

        $productTypes = Cache::remember('productTypes_select', 3600, function () {
            return Product::query()->orderBy("name", "asc")->get();
        });

        // try {
        //     DB::beginTransaction();

        //     DB::commit();
        // } catch (\Exception $e) {
        //     //throw $th;
        //     DB::rollBack();

        //     return back()->with('err', $e->getMessage());
        // }

        $barcode = $this->generateUniqueNumber();


        return view('dashboard.productDetail.create', compact("categories", "sizes", "materials", "colors", "productTypes", 'barcode'));
    }



    public function store(CreateRequest $request)
    {

        $status = (ProductStatus::getProductStatusId($request->status));
        $product_detail = null;
        try {
            DB::beginTransaction();

            $product_detail = ProductDetail::query()->create([
                'product_id' => $request->product_type,
                'color_id' => $request->product_color,
                'category_id' => $request->product_category,
                'size_id' => $request->product_size,
                'material_id' => $request->product_material,
                'tag_id' => $request->product_tag,
                'other_label' => $request->product_name,
                'other_value' => $request->description,
                'price' => $request->price,
                'barcode_number' => $request->barcode,
                'quantity' => $request->quantity,
                'discount' => $request->discount,
                'status' =>   $status,
                'publishing_at' => $request->publishing_at
            ]);

            DB::commit();
        } catch (\Exception $e) {
            // throw $th;
            DB::rollBack();

            // return back()->with('err', $e->getMessage());
        }
        if ($product_detail && $product_detail->id)
            $this->savePhotos($request, $product_detail->id);

        return to_route("admin.productDetails.createPage")->with("success", "Ugurla elave olundu");
    }

    public function edit($id)
    {

        $product = ProductDetail::query()
            ->select([
                "id",
                "product_id",
                "other_label As name",
                "other_value As description",
                "quantity",
                "status",
                "barcode_number As barcode",
                "price",
                "category_id",
                "size_id",
                "color_id",
                "tag_id",
                'status',
                'discount',
                "material_id",
                "publishing_at"
            ])

            ->where("id", $id)
            ->with("productColor")

            ->first();


        $categories = Cache::remember('categories_select', 3600, function () {
            return Category::query()->orderByDesc("id")->get();
        });

        $sizes = Cache::remember('sizes_select', 3600, function () {
            return Size::query()->orderByDesc("id")->get();
        });

        $materials = Cache::remember('materials_select', 3600, function () {
            return Material::query()->orderByDesc("id")->get();
        });

        $colors = Cache::remember('colors_select', 3600, function () {
            return Color::query()->orderByDesc("id")->get();
        });

        $tags = Cache::remember('tags_select', 3600, function () {
            return Tag::query()->orderByDesc("id")->get();
        });

        $productTypes = Cache::remember('productTypes_select', 3600, function () {
            return Product::query()->orderByDesc("name")->get();
        });

        if ($product == null) {
            return to_route("admin.product_details.index");
        }



        return view('dashboard.productDetail.edit', compact("categories", "sizes", "materials", "colors", "tags", "productTypes", "product"));
    }

    public function update(EditRequest $request, $id)
    {

        $status = (ProductStatus::getProductStatusId($request->status));

        try {
            DB::beginTransaction();

            ProductDetail::query()
                ->where("id", $id)
                ->update([
                    "other_label" => $request->product_name,
                    "other_value" => $request->description,
                    "quantity"  => $request->quantity,
                    'status' =>   $status,
                    'barcode_number' => $request->barcode,
                    'price' => $request->price,
                    'category_id' => $request->product_category,
                    'color_id' => $request->product_color,
                    'size_id' => $request->product_size,
                    'tag_id' => $request->product_tag,
                    'material_id' => $request->product_material,
                    'discount' => $request->discount,
                    'publishing_at' => $request->publishing_at
                ]);

            DB::commit();
        } catch (\Exception $e) {
            //throw $th; 
            DB::rollBack();
            // return $e;
        }

        if ($request->product_image || $request->product_media)
            $this->savePhotos($request, $id);

        return to_route('admin.productDetails.index')->with("success", "Mehsul ugurla yenilendi");
    }

    public function delete($id)
    {
        try {
            DB::beginTransaction();

            $product = ProductDetail::query()->where("id", $id)->first();

            if ($product == null) {
                return back();
            }

            ProductDetail::query()->where("id", $id)->delete();

            DB::commit();

            return back()->with("success", "Mehsul ugurla silindi");
        } catch (\Exception $e) {
            //throw $th;
            DB::rollBack();

            // return back()->with('err', $e->getMessage());
        }
    }


    private function savePhotos($request, $productDetailId)
    {
        $year = date("Y");
        $month = date("m");
        $day = date("d");

        if ($request->product_image) {
            // image new name
            $filename = uniqid() . "." . $request->product_image->extension();

            // image location
            $filenameWithUpload = "/storage/products/$year/$month/$day/$filename";

            // image public folder save location
            $request->product_image->storeAs("/public/products/$year/$month/$day", $filename);

            // product_image one
            ProductDetailPhoto::query()
                ->create([
                    'product_detail_id' => $productDetailId,
                    'photo' => $filenameWithUpload
                ]);
        }

        // product_image multiple
        $insertPhoto = [];

        if ($request->product_media) {
            foreach ($request->product_media as $photo) {

                $filename = uniqid() . "." . $photo->extension(); //image new name

                $filenameWithUpload = "/storage/products/$year/$month/$day/$filename"; //image location

                $photo->storeAs("/public/products/$year/$month/$day", $filename); //image save location

                $insertPhoto[] = [
                    'product_detail_id' => $productDetailId,
                    'photo' => $filenameWithUpload,
                    'created_at' => now(),
                    'updated_at' => now()
                ];
            }

            ProductDetailPhoto::query()
                ->insert($insertPhoto);
        }
    }
}
