<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Brand;
use App\Models\Product;

class Category extends Model
{
    protected $fillable = [
        'name',
        'image',
    ];

    public function brands()
    {
        return $this->hasMany(Brand::class);
    }

    public function products()
    {
        return $this->hasManyThrough(Product::class, Brand::class);
    }
}
