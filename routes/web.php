<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\backend\AdminController;
use App\Http\Controllers\backend\CategoryController;
use App\Http\Controllers\backend\CustomerController;
use App\Http\Controllers\backend\ProductController;
use Illuminate\Support\Facades\Route;





Auth::routes();




Route::get('/dashboard',[DashboardController::class,'index'])->name('dashboard');

Route::get('/category/{id?}',[CategoryController::class,'index'])->name('category.index');
Route::post('/category/store',[CategoryController::class,'store'])->name('category.store');
Route::patch('/category/update/{id}',[CategoryController::class,'update'])->name('category.update');
Route::get('/category/destroy/{id}',[CategoryController::class,'destroy'])->name('category.destroy');
Route::get('/category/featured/{id}',[CategoryController::class,'featured'])->name('category.featured');


Route::get('/product',[ProductController::class,'index'])->name('product.index');
Route::get('/product/create',[ProductController::class,'create'])->name('product.create');
Route::post('/product/store',[ProductController::class,'store'])->name('product.store');

Route::get('/dashboard/customer',[CustomerController::class,'index'])->name('customer.index');
Route::get('/dashboard/customer/destroy/{id}',[CustomerController::class,'destroy'])->name('customer.destroy');

Route::get('/dashboard/admin',[AdminController::class,'index'])->name('admin.index');



