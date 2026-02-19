<?php

namespace App\Http\Controllers;

use App\Models\ProductDetail;
use Illuminate\Http\Request;

class ProductDetailsController extends Controller
{
    public function showProductDetail()
    {

        // $products = ProductDetail::query()->with("productName")->get();

        // $products = ProductDetail::query()->from('product_details as pd')
        //     ->select(
        //         'pd.product_id',
        //         'p.name',
        //     )
        //     // ->where('pd.product_id', 'p.id')
        //     ->join('products as p', 'p.id', 'pd.product_id')
        //     ->get();

        $products = ProductDetail::query()
            // ->select(
            //     'products.name',
            //     // 'productName.body'
            // )
            ->where("product_details.product_id", 1)
            ->with('productName')
            ->with('productColor')
            ->with('productCategory')
            ->with('productSize')
            ->with('productMaterial')
            ->with('productTag')
            ->get();

        // return $products->count();
        return view('productDetail', compact('products'));
    }
}
