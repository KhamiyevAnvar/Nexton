<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardProductController extends Controller
{
    public function store()
    {
        return view("dashboard.product.products");
    }

    public function createPage()
    {
        return view("dashboard.product.create");
    }

    public function create()
    {
        return redirect()->back();
    }

    public function edit()
    {
        return view("dashboard.product.edit");
    }


    public function update()
    {
        return redirect()->back();
    }

    public function delete()
    {
        // return view("dashboard.product.edit");
    }
}
