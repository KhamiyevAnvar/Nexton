<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Stichoza\GoogleTranslate\GoogleTranslate;

class HomeController extends Controller
{
    public function index()
    {

        $recommendations = ProductDetail::query()
            ->with('products')
            ->with('productImages')
            ->with('productCategory')
            ->orderByDesc("id")
            ->limit(6)
            ->get();

        // return $recommendations;

        $bestSellers = ProductDetail::query()
            ->with('products')
            ->with('productImages')
            ->with('productCategory')
            ->limit(6)
            ->get();
        // return $bestSellers;


        // google translate
        $tr = new GoogleTranslate('en');
        $tr->setSource('en')->setTarget(app()->getLocale());

        return view('site.home.index', compact('recommendations', 'bestSellers', 'tr'));
    }

    public function about()
    {

        // $products = Product::query()->orderByDesc("id")->get();;

        return view('site.about');
    }
}
