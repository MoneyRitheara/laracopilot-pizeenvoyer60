<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $categories = [
            ['name' => 'Electronics', 'description' => 'Computers, smartphones, tablets, and electronic accessories'],
            ['name' => 'Fashion', 'description' => 'Clothing, shoes, and fashion accessories for men and women'],
            ['name' => 'Home & Garden', 'description' => 'Furniture, home decor, kitchen items, and garden supplies'],
            ['name' => 'Sports & Outdoors', 'description' => 'Sports equipment, outdoor gear, and fitness accessories'],
            ['name' => 'Books & Media', 'description' => 'Books, magazines, movies, music, and digital media'],
            ['name' => 'Toys & Games', 'description' => 'Toys, board games, video games, and entertainment'],
            ['name' => 'Beauty & Health', 'description' => 'Cosmetics, skincare, health supplements, and wellness products'],
            ['name' => 'Automotive', 'description' => 'Car parts, accessories, tools, and automotive supplies']
        ];
        
        foreach ($categories as $category) {
            Category::create([
                'name' => $category['name'],
                'slug' => \Illuminate\Support\Str::slug($category['name']),
                'description' => $category['description'],
                'active' => true
            ]);
        }
    }
}