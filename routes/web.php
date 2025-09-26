<?php

// use App\Http\Controllers\addCategory;
use App\Http\Controllers\AddcategoryController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

//Without need ProductController Page
// Route::get('/Product', function () {
//     return view('Product.index');
// })->name('Product.index');


//Need to  Use ProductController Page
Route::get('/Product',[ProductController::class,'index'])->name('Product.index'); 

// Insert Product
Route::get('/Product/create',[ProductController::class,'create'])->name('Product.create');
Route::post('/Product',[ProductController::class,'store'])->name('Product.store');

// Update Product
Route::get('/Product/{product}/edit',[ProductController::class,'edit'])->name('Product.edit');
Route::put('/Product/{product}',[ProductController::class,'update'])->name('Product.update');

// Delete Product
Route::delete('/Product/{product}',[ProductController::class,'destroy'])->name('Product.destroy');

//Add Category
Route::get('/Product/addCategory',[AddcategoryController::class,'create_category'])->name('Product.Category.addCategory');
Route::post('/Product/Category',[AddcategoryController::class,'store_category'])->name('Product.Category.store_category');

