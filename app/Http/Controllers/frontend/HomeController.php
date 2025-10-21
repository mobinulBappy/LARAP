<?php

namespace App\Http\Controllers\frontend;

use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class HomeController extends Controller
{
    function index(){
        $categories = Category::select('id','title','slug','icon')->get();
        return view('frontend.homepage',compact('categories'));
    }
}
