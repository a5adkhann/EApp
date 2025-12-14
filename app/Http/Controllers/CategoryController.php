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
        

        if ($request->hasFile('image')) {
    $imagePath = $request->file('image')->store('categories', 'public');
    
    $category->image = $req->image;
}

        $category->save();


        return redirect("/dashboard/addcategory");
    }
}