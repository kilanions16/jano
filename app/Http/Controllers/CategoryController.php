<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
class CategoryController extends Controller
{
public function index()
{
    $categories = Category::all();

    return view('admin.categories.index', compact('categories'));
}
public function create()
{
    return view('admin.categories.create');
}
public function store(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255|unique:categories,name',
        'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
    ]);

    $imagePath = $request->file('image')->store('categories', 'public');

    Category::create([
        'name' => $request->name,
        'image' => $imagePath,
    ]);

    return redirect()->route('admin.categories.index');
}
public function edit(Category $category)
{
    return view('admin.categories.edit', compact('category'));
}
public function update(Request $request, Category $category)
{
    $request->validate([
        'name' => 'required|string|max:255|unique:categories,name,' . $category->id,
        'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
    ]);

    $category->name = $request->name;

    if ($request->hasFile('image')) {
        $imagePath = $request->file('image')->store('categories', 'public');
        $category->image = $imagePath;
    }

    $category->save();

    return redirect()->route('admin.categories.index');
}
public function destroy(Category $category)
{
    $category->delete();

    return redirect()->route('admin.categories.index');
}
}

