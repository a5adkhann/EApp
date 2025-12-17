<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    function addproduct(Request $req){
        $product = new Product();

        $product->name = $req->name;
        $product->category = $req->category;
        $product->price = $req->price;
        $product->quantity = $req->quantity;
        $product->description = $req->description;
        $product->status = $req->status;
        $product->save();


        return redirect("/dashboard/addproduct");
    }

    function getProductsDashboard(){
        $products = Product::all();

        return view("admin.products.index", compact("products"));
    }

    function getProductsWeb(){
        $products = Product::all();

        return view("frontend.index", compact("products"));
    }
}
