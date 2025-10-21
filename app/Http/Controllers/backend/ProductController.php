<?php

namespace App\Http\Controllers\backend;

use App\Models\Gallery;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Traits\SlugGenerator;
use App\Traits\Traits\UploadMedia;
use App\Http\Controllers\Controller;

class ProductController extends Controller
{
    use UploadMedia,SlugGenerator;
    function index(){
        return view('backend.product.index');
    }

    function create(){
        $categories = Category::get();
        return view('backend.product.create',compact('categories'));
    }

    function store(Request $request){
        $request->validate([
            'title' => 'required',
            'price' => 'required|numeric',
            'sell_price' => 'nullable|numeric',
            'stock' => 'integer',
            'image' => 'nullable|mimes:png,jpg,svg,jepg,webp',
            'gall_img.*' => 'nullable|mimes:png,jpg,svg,jepg,webp',
        ]);

        

        $slug = $this->slugBuild(Product::class,str($request->title)->slug());
        $gallimages = $this->uploadMultiMedia($request->gall_img, $slug,'gallery');
        $product = new Product();
        $product->title = $request->title;
        $product->slug = $slug;
        $product->price = $request->price;
        $product->sell_price = $request->sell_price;
        $product->sku = $request->sku;
        $product->stock = $request->stock;
        $product->image = $request->image ? $this->uploadSingleMedia($request->image, $slug,'product') : $product->image;
        $product->short_detail = $request->short_detail;
        $product->long_detail = $request->long_detail;
        $product->additional_info = $request->additional_info;
        $product->save();
        if($product){
            foreach($gallimages as $gallImg){
            $gall = new Gallery();
            $gall->product_id = $product->id;
            $gall->gall_img = $gallImg;         
            $gall->save();
            }
            
            $product->categories()->sync($request->categories);
        }
        return back();
    }
}
