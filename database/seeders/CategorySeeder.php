<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        Category::firstOrCreate(['name' => 'Sunglasses']);
        Category::firstOrCreate(['name' => 'Optical']);
        Category::firstOrCreate(['name' => 'Clip-On Eyewear']);
        Category::firstOrCreate(['name' => 'Accessories']);
    }
}
