<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $sunglasses = Category::where('name', 'Sunglasses')->firstOrFail();

        $dior = Brand::where('name', 'Dior')
            ->where('category_id', $sunglasses->id)
            ->firstOrFail();

        Product::firstOrCreate(
            [
                'name' => 'JANO Demo Sunglasses',
                'brand_id' => $dior->id,
                'category_id' => $sunglasses->id,
            ],
            [
                'description' => 'Elegant sunglasses with a timeless design.',
                'price' => 500,
                'image' => null,
                'brand' => 'Dior',
                'target' => 'Unisex',
                'stock' => 10,
            ]
        );
    }
}
