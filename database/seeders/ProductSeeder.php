<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;
class ProductSeeder extends Seeder
{


    public function run(): void
    {
        $categories = Category::all();

         for ($i = 1; $i <= 10; $i++) {
            Product::create([
                'name' => "منتج تجريبي $i",
                'category_id' => $categories->random()->id,
                'description' => "وصف تجريبي للمنتج رقم $i. منتج عالي الجودة ويستحق التجربة.",
                'image_path' => "assets\img\categories\labtop.jpg",
                'price' => rand(250, 500) + 0.99, 
                'quantity' => rand(1, 100),     
            ]);
    }
}
}
