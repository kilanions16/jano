<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Category;
use Illuminate\Database\Seeder;

class BrandSeeder extends Seeder
{
    public function run(): void
    {
        $sunglasses = Category::where('name', 'Sunglasses')->firstOrFail();
        $optical = Category::where('name', 'Optical')->firstOrFail();
        $clipOn = Category::where('name', 'Clip-On Eyewear')->firstOrFail();
        $accessories = Category::where('name', 'Accessories')->firstOrFail();

        Brand::firstOrCreate(['name' => 'Dior', 'category_id' => $sunglasses->id]);
        Brand::firstOrCreate(['name' => 'Ray-Ban', 'category_id' => $sunglasses->id]);

        Brand::firstOrCreate(['name' => 'GUCCI', 'category_id' => $optical->id]);
        Brand::firstOrCreate(['name' => 'Dior', 'category_id' => $optical->id]);

        Brand::firstOrCreate(['name' => 'Charmant', 'category_id' => $clipOn->id]);
        Brand::firstOrCreate(['name' => 'Ray-Ban', 'category_id' => $clipOn->id]);

        Brand::firstOrCreate(['name' => 'Ray-Ban', 'category_id' => $accessories->id]);
        Brand::firstOrCreate(['name' => 'charmant', 'category_id' => $accessories->id]);
        Brand::firstOrCreate(['name' => 'GUCCI', 'category_id' => $accessories->id]);
        Brand::firstOrCreate(['name' => 'Silhouette', 'category_id' => $accessories->id]);
        Brand::firstOrCreate(['name' => 'FENDI', 'category_id' => $accessories->id]);
    }
}
