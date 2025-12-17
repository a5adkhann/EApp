<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    function addcategory(Request $req){
        $category = new Category();

        $category->name = $req->name;
        $category->description = $req->description;
        $category->save();


        return redirect("/dashboard/addcategory");
    }
}