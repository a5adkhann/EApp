<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CategoryController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('frontend.index');
});

Route::get('/dashboard', function () {
    return view('admin.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';



// Dashboard
Route::prefix('dashboard')->group(function(){

// ********* Category ************//
Route::get("/addcategory", function(){
    return view("admin.categories.form");
})->name("dashboard.addcategory");

Route::post("/addcategory", [CategoryController::class, "addcategory"])->name("dashboard.addcategory");

Route::get("/listcategories", function(){
    return view("admin.categories.index");
})->name("dashboard.listcategories");

// ********* Product ************//
Route::get("/addproduct", function(){
    return view("admin.products.form");
})->name("dashboard.addproduct");

Route::post("/addproduct", [ProductController::class, "addproduct"])->name("dashboard.addproduct");

Route::get("/listproducts", function(){
    return view("admin.products.index");
})->name("dashboard.listproducts");
});

Route::get('/', [ProductController::class, 'getProductsWeb']);
Route::post('/add-to-cart', [CartController::class, 'add']);
Route::get('/cart', [CartController::class, 'get']);
Route::get('/deletecartitem/{id}', [CartController::class, 'deletecartitem']);

