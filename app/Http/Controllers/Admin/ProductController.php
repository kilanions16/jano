<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    
public function index(Request $request)
{
    $query = Product::with(['category', 'brand']);

    if ($request->filled('search')) {
        $query->where('name', 'like', '%' . $request->search . '%');
    }

    if ($request->filled('category_id')) {
        $query->where('category_id', $request->category_id);
    }

    if ($request->filled('brand_id')) {
        $query->where('brand_id', $request->brand_id);
    }

    if ($request->filled('target')) {
        $query->where('target', $request->target);
    }

    $products = $query->paginate(8)->withQueryString();
    $categories = Category::all();
    $brands = Brand::all();

    return view('admin.products.index', compact(
        'products',
        'categories',
        'brands'
    ));
}


    public function create()
    {
        $categories = Category::all();
        $brands = Brand::all();

        return view('admin.products.create', compact('categories', 'brands'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',

            'brand_id' => [
                'required',
                Rule::exists('brands', 'id')
                    ->where('category_id', $request->category_id),
            ],

            'description' => 'required',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'target' => 'required',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image',
        ]);

        $brand = Brand::findOrFail($validated['brand_id']);

        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
        }

        Product::create([
            'name' => $validated['name'],
            'brand' => $brand->name,
            'brand_id' => $brand->id,
            'description' => $validated['description'],
            'price' => $validated['price'],
            'category_id' => $validated['category_id'],
            'target' => $validated['target'],
            'stock' => $validated['stock'],
            'image' => $imagePath,
        ]);

        return redirect()->route('admin.product.index');
    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        $brands = Brand::all();

        return view('admin.products.edit', compact(
            'product',
            'categories',
            'brands'
        ));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',

            'brand_id' => [
                'required',
                Rule::exists('brands', 'id')
                    ->where('category_id', $request->category_id),
            ],

            'description' => 'required',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'target' => 'required',
            'stock' => 'required|integer|min:0',
        ]);

        $brand = Brand::findOrFail($validated['brand_id']);

        $product->update([
            'name' => $validated['name'],
            'brand' => $brand->name,
            'brand_id' => $brand->id,
            'description' => $validated['description'],
            'price' => $validated['price'],
            'category_id' => $validated['category_id'],
            'target' => $validated['target'],
            'stock' => $validated['stock'],
        ]);

        return redirect()->route('admin.product.index');
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('admin.product.index');
    }
}
