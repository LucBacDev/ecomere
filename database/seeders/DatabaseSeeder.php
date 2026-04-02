<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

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

        // Create sample products
        $products = [
            ['name' => 'Trendy T-Shirt', 'description' => 'Comfortable cotton t-shirt', 'price' => 29.99],
            ['name' => 'Denim Jeans', 'description' => 'Classic blue denim', 'price' => 79.99],
            ['name' => 'Summer Dress', 'description' => 'Light and flowing summer dress', 'price' => 49.99],
            ['name' => 'Sports Shorts', 'description' => 'Perfect for workouts', 'price' => 34.99],
            ['name' => 'Cozy Hoodie', 'description' => 'Warm and comfortable hoodie', 'price' => 59.99],
            ['name' => 'Casual Sneakers', 'description' => 'Stylish everyday sneakers', 'price' => 89.99],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
