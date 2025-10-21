<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Category extends Model
{
       protected function title(): Attribute
    {
        return Attribute::make(
            get: fn (string $value) => str($value)->headline(),

        );
    }

    function subcategories(){
        return $this->hasMany(Category::class);
    }

    function category(){
        return $this->belongsTo(Category::class);
    }

    function products(){
     return $this->belongsToMany(Product::class);
    }

    
}
