<?php

namespace App\Http\Controllers\backend;

use App\Models\Category;
use Illuminate\Http\Request;
use App\Traits\SlugGenerator;
use App\Traits\Traits\UploadMedia;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;

class CategoryController extends Controller
{
    use SlugGenerator,UploadMedia;
    function index($id = null){
        $editedcategory = $id ? Category::findOrFail($id): null;
        $categories = Category::latest()->with('subcategories')->where('category_id',null)->paginate(15);
        return view('backend.category.index',compact('categories','editedcategory'));
    }

    function store(Request $request){
       $request->validate([
        'title'=>'required',
        'category_icon'=> 'nullable|mimes:png,jpg,webp,svg,jepg'
       ]);

       $slug = $this->slugBuild(Category::class, str($request->title)->slug());
       $upload = $this->uploadSingleMedia($request->category_icon,$slug,'category');
       $category = new Category();
       $category->title = $request->title;
       $category->slug = $slug;
       $category->icon = $upload ?? $category->icon;
       $category->category_id = $request->parentCategory;
       $category->save();
       return back();
    }

   function update(Request $request, $id){
    // $slug = $this->slugBuild(Category::class, str($request->title)->slug());
    $category = Category::findOrFail($id);
    $category->title = $request->title;  
    $category->slug = str($request->title)->slug(); 
    $category->icon = $request->category_icon ? $this->uploadSingleMedia($request->category_icon,$category->slug,'category',$category->icon):$category->icon;
    $category->category_id = $request->parentCategory; 
    $category->save();
    return redirect(route('category.index'));
 }

    function destroy($id){
        $category = Category::findOrFail($id);
        if($category->icon && Storage::disk('public')->exists($category->icon)){
            Storage::disk('public')->delete($category->icon);
        }
        $category->delete();
        return back();
    }

    function featured($id){
     $category = Category::findOrFail($id);
     $category->featured =! $category->featured;
     $category->save();
     return back();
    }

}
