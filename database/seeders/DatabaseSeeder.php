<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Http;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Admin',
            'email' => 'admin@test.com',
            'password' => bcrypt('admin123'),
            'is_admin' => true,
        ]);

        // Create categories
        $categories = collect([
            ['name' => 'Outerwear', 'slug' => 'outerwear', 'type' => 'men'],
            ['name' => 'Knitwear', 'slug' => 'knitwear', 'type' => 'men'],
            ['name' => 'Tailoring', 'slug' => 'tailoring', 'type' => 'men'],
            ['name' => 'Trousers', 'slug' => 'trousers', 'type' => 'men'],
            ['name' => 'Accessories', 'slug' => 'accessories', 'type' => 'men'],
            ['name' => 'Dresses', 'slug' => 'dresses', 'type' => 'women'],
            ['name' => 'Blouses', 'slug' => 'blouses', 'type' => 'women'],
            ['name' => 'Skirts', 'slug' => 'skirts', 'type' => 'women'],
        ]);

        foreach ($categories as $categoryData) {
            Category::updateOrCreate(['slug' => $categoryData['slug']], $categoryData);
        }

        // Sample products with image urls
        $products = [
            ['name' => 'Structured Wool Blazer', 'description' => 'FW24 Architecture Series', 'price' => 420.00, 'category' => 'Tailoring', 'image_url' => 'https://images.pexels.com/photos/298863/pexels-photo-298863.jpeg?auto=compress&cs=tinysrgb&w=1600'],
            ['name' => 'Studio Tote Large', 'description' => 'Vegetable Tanned Leather', 'price' => 280.00, 'category' => 'Accessories', 'image_url' => 'https://images.pexels.com/photos/63914/pexels-photo-63914.jpeg?auto=compress&cs=tinysrgb&w=1600'],
            ['name' => 'Raw Silk Slip', 'description' => 'Summer Archives', 'price' => 310.00, 'category' => 'Outerwear', 'image_url' => 'https://images.pexels.com/photos/2983464/pexels-photo-2983464.jpeg?auto=compress&cs=tinysrgb&w=1600'],
            ['name' => 'Relaxed Tailored Trousers', 'description' => 'Minimalist fit', 'price' => 220.00, 'category' => 'Trousers', 'image_url' => 'https://images.pexels.com/photos/2610660/pexels-photo-2610660.jpeg?auto=compress&cs=tinysrgb&w=1600'],
            ['name' => 'Contemporary Knit Pullover', 'description' => 'Soft cashmere blend', 'price' => 160.00, 'category' => 'Knitwear', 'image_url' => 'https://images.pexels.com/photos/4046302/pexels-photo-4046302.jpeg?auto=compress&cs=tinysrgb&w=1600'],
            ['name' => 'Everyday Classic Sneakers', 'description' => 'Comfortable urban essentials', 'price' => 110.00, 'category' => 'Accessories', 'image_url' => 'https://images.pexels.com/photos/2529148/pexels-photo-2529148.jpeg?auto=compress&cs=tinysrgb&w=1600'],
        ];

        foreach ($products as $productData) {
            $productData['image_url'] = 'https://nhatminhsports.vn/wp-content/uploads/2025/07/BST-ao-7.jpg';
            $category = Category::where('name', $productData['category'])->first();
            $localImagePath = null;

            if (!empty($productData['image_url'])) {
                try {
                    $imageContents = Http::timeout(10)->get($productData['image_url'])->body();
                    $fileName = 'products/' . now()->timestamp . '_' . preg_replace('/[^a-z0-9-.]/', '_', strtolower($productData['name'])) . '.jpg';
                    Storage::disk('public')->put($fileName, $imageContents);
                    $localImagePath = $fileName;
                } catch (\Throwable $e) {
                    // ignore image download failure and continue without image
                }
            }

            Product::updateOrCreate(
                ['name' => $productData['name']],
                [
                    'description' => $productData['description'],
                    'price' => $productData['price'],
                    'category_id' => $category->id ?? null,
                    'image' => $localImagePath,
                    'sizes' => ['S', 'M', 'L', 'XL'],
                ]
            );
        }
    }
}
