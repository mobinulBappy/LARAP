<?php
use App\Http\Controllers\frontend\archiveProduct;
use App\Http\Controllers\frontend\LoginController;
use App\Http\Controllers\frontend\RegisterController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\frontend\HomeController;


Route::get('/',[HomeController::class,'index'])->name('home');

Route::get('/categories/{slug}',[archiveProduct::class,'categoryShow'])->name('frontend.category.show');


Route::get('/sign-in',[LoginController::class,'showLoginForm'])->name('customer.login');
Route::post('/sign-in/confirm',[LoginController::class,'login'])->name('customer.login.confirm');

Route::get('/sign-up',[RegisterController::class,'showRegistrationForm'])->name('customer.register');
Route::post('/sign-up/confirm',[RegisterController::class,'register'])->name('customer.register.confirm');