<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use Illuminate\Http\Request;

class CartController extends Controller
{
    function add(Request $req){
        $cart = new Cart();

        $cart->product_name = $req->product_name;
        $cart->product_price = $req->product_price;

        $cart->save();
        return redirect("/");
    }

    function get(){
        $cart = Cart::all();

        return view("frontend.cart", compact("cart"));
    }

    function deletecartitem($id){
        $cart = Cart::find($id);

        $cart->delete();
        return redirect("/cart");
    }
}
