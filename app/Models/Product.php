<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{

    protected $fillable = [
        'title',
        'slug',
        'price',
        'sell_price',
        'sku',
        'stock',
        'image',
        'short_detail',
        'long_detail',
        'additional_info',
        'featured'
  ];

  function categories(){
    return $this->belongsToMany(Category::class);
  }
}