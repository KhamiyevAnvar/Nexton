<?php

namespace App\Http\Controllers\Site;


use App\Http\Controllers\Controller;
use App\Models\Basket;
use App\Models\Category;
use App\Models\Color;
use App\Models\Product;
use App\Models\ProductDetail;
use App\Models\ProductDetailPhoto;
use App\Models\Size;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;
use Stichoza\GoogleTranslate\GoogleTranslate;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        // return $request;
        $products = ProductDetail::query()
            ->where('quantity', '>', 0)
            ->with('products')
            ->with('productImages')
            ->with('productCategory');

        $categories = Category::query()
            ->get();

        $colors = Color::query();
        // return $request->maxPrice;

        if ($request->minPrice != null && $request->maxPrice != null) {

            $colorPrices = [];
            foreach (
                $products
                    ->where('price', '>', $request->minPrice)
                    ->where('price', '<', $request->maxPrice)
                    ->get() as $product
            ) {
                $colorPrices[] = $product->color_id;
            }

            $colors =  $colors
                ->whereIn("id", $colorPrices);
        }

        if ($request->categoriesFilter !== null) {
            $colorIds = [];
            foreach (
                $products
                    ->where('price', '>', $request->minPrice)
                    ->where('price', '<', $request->maxPrice)
                    ->whereIn('category_id', $request->categoriesFilter)
                    ->get() as $product
            ) {
                $colorIds[] = $product->color_id;
            }

            $colors =  $colors
                ->whereIn("id",   $colorIds);
        }

        $colors = $colors->get();


        if ($request->colors) {
            $products =  $products
                ->whereIn('color_id', $request->colors);
        }
        // return $request->search;
        if ($request->search) {

            $products =  $products->whereHas('products', function ($query) use ($request) {
                $search = Str::of($request->search)->lower();
                $query->where('name', 'like', '%' . $search . '%');
            });
        }



        $products =  $products->orderByDesc("id")
            ->paginate(9)
            ->onEachSide(1);

        $products =  $products->appends($request->all());


        // return $products;


        // google translate
        // $tr = new GoogleTranslate('en');
        // $tr->setSource('en')->setTarget(app()->getLocale());

        return view('site.products.index', compact('products', 'categories', 'colors'));
    }

    public function detail(Request $request, $locale, $id, $colorId)
    {
        $product = Product::query()
            ->where("id", $id)
            ->with('productDetail.productImages')
            ->first();

        if (!$product) {
            return   to_route('products', app()->getLocale());
        }


        if ($product == null) {
            return back();
        }


        $productDetail = $product->productDetail;
        $price = 0;
        $discount = 1;

        foreach ($productDetail as $detail) {
            if ($detail->color_id == $colorId) {
                $price =  $detail->price;
                $discount =  $detail->discount;
            }
        }

        // color
        $colorArr = [];
        foreach ($product->productDetail as $color) {
            $colorArr[] = $color->color_id;
        }

        $colors = Color::query()
            ->whereIn('id', $colorArr)
            ->get();

        // size
        $sizeArr = [];
        $productDetailId = 0;
        foreach ($product->productDetail as $size) {
            if ($colorId == $size->color_id) {
                $sizeArr[] = $size->size_id;
            }
        }

        $sizes = Size::query()
            ->whereIn('id', $sizeArr)
            ->get();


        $basket = Basket::query()
            ->where("product_detail_id", $product->productDetail[0]->id)
            ->where("user_id", auth()->id())
            ->first();


        $productImages = ProductDetail::query()
            ->where("color_id", $colorId)
            ->where('product_id', $id)
            ->with('productImages')

            ->first();

        if ($productImages == null) {
            return to_route('products', app()->getLocale());
        }
        // return  $productImages;
        // return $productImages;

        // return $product->productDetail[0]->productImages;

        return view('site.products.detail', compact('product', 'sizes', 'colors', 'colorId', 'price', 'discount', 'basket', 'productImages'));
    }

    // api products page local storage
    public static function sendProductDataBasket(Request $request)
    {
        $productData = $request->all();
        $productDataUserId = $productData['userId'];

        $basket = Basket::query()
            ->select('product_detail_id', 'quantity', 'user_id')
            ->where("user_id",  $productDataUserId)
            ->get();

        foreach ($productData['products'] as $product) {
            $isFound = false;

            if (count($basket) > 0) {
                foreach ($basket as $basketProduct) {
                    if ($basketProduct['product_detail_id'] ==  $product['id']) {
                        Basket::query()
                            ->where('product_detail_id', $product['id'])
                            ->update([
                                'quantity' => $product['count'], //+ $basketProduct->quantity
                            ]);

                        $isFound = true;
                        break;
                    }
                }
            };



            if (!$isFound) {
                Basket::query()
                    ->create([
                        'product_detail_id' => (int)$product['id'],
                        'user_id' => $productDataUserId,
                        'quantity' => $product['count'],
                    ]);
            }
        }

        $basketCount = Basket::query()
            ->where("user_id",  $productDataUserId)
            ->count();

        return response([
            'count' => $basketCount
        ], 200);
    }

    // only products detail page
    // detail page local storage api
    // get product detail and add localstorage
    public static function getProductDetail(Request $request)
    {
        $requestAll = $request->all();
        $sizeId =  $requestAll['sizeId'];
        $colorId =  $requestAll['colorId'];
        $productId =  $requestAll['productId'];

        $product = ProductDetail::query()
            ->where("size_id",  $sizeId)
            ->where("color_id",  $colorId)
            ->where("product_id",  $productId)
            ->first();


        return response([
            'id' =>   $product->id,
            'count' =>   $product->quantity,
        ], 200);
    }

    // api
    // product detail add store
    public function basketProductDetailAddStore(Request $request)
    {

        // return $request->all();
        $requestAll = $request->all();
        $basketUserId =  $requestAll['userId'];
        $basketProductId = $requestAll['productId'];
        $basketCount =  $requestAll['count'];

        $productDetail = ProductDetail::query()
            ->where('id', $basketProductId)
            ->first();

        $basket = Basket::query()
            ->select('product_detail_id', 'quantity', 'user_id')
            ->where("user_id",  $basketUserId)
            ->get();

        $isFound = false;
        if ($basket) {
            foreach ($basket as $basketItem) {

                if ($basketItem['product_detail_id'] ==  $basketProductId && $basketItem['quantity'] <= $productDetail->quantity) {
                    Basket::query()
                        ->where('product_detail_id', $basketProductId)
                        ->where('user_id', $basketUserId)
                        ->update([
                            'quantity' =>  $basketCount,
                        ]);

                    $isFound = true;
                    break;
                } else {
                    $isFound = true;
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

            $otherCount = 1;
        }



        return response([
            'count' => $basket->count() + $otherCount,
        ], 200);
    }
}
