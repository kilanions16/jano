<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function category($id)
    {
        $category = Category::with('brands')->findOrFail($id);

        $products = $category->products()->with('brand')->paginate(8);

        $brands = $category->brands;

        return view('products.category', compact(
            'category',
            'products',
            'brands'
        ));
    }

    public function show($id)
    {
        $product = Product::with(['category', 'brand'])->findOrFail($id);

        return view('products.show', compact('product'));
    }
    public function search(Request $request)
{
    $query = $request->input('search');

    $products = Product::where('name', 'like', '%' . $query . '%')->get();

    return view('products.search', compact('products', 'query'));
}}