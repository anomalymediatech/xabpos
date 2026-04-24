<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. User
        User::updateOrCreate(
            ['email' => 'admin@xabpos.com'],
            ['name' => 'Admin Xabpos', 'password' => Hash::make('password')]
        );

        // 2. Categories
        $categories = [
            ['name' => 'Food', 'description' => 'Delicious main courses and snacks'],
            ['name' => 'Drinks', 'description' => 'Refreshing beverages'],
            ['name' => 'Pastries', 'description' => 'Freshly baked goods'],
        ];

        foreach ($categories as $cat) {
            Category::updateOrCreate(['name' => $cat['name']], $cat);
        }

        $catFood = Category::where('name', 'Food')->first();
        $catDrink = Category::where('name', 'Drinks')->first();
        $catPastry = Category::where('name', 'Pastries')->first();

        // 3. Products (10 items)
        $products = [
            ['name' => 'Gourmet Burger', 'price' => 45000, 'category_id' => $catFood->id, 'stock' => 50, 'image' => '/images/products/gourmet_burger.png'],
            ['name' => 'Classic Fries', 'price' => 15000, 'category_id' => $catFood->id, 'stock' => 100, 'image' => null],
            ['name' => 'Chicken Wings', 'price' => 30000, 'category_id' => $catFood->id, 'stock' => 40, 'image' => null],
            
            ['name' => 'Coffee Latte', 'price' => 25000, 'category_id' => $catDrink->id, 'stock' => 60, 'image' => '/images/products/coffee_latte.png'],
            ['name' => 'Fruit Smoothie', 'price' => 28000, 'category_id' => $catDrink->id, 'stock' => 30, 'image' => '/images/products/fruit_smoothie.png'],
            ['name' => 'Iced Lemon Tea', 'price' => 12000, 'category_id' => $catDrink->id, 'stock' => 80, 'image' => null],
            ['name' => 'Mineral Water', 'price' => 5000, 'category_id' => $catDrink->id, 'stock' => 200, 'image' => null],

            ['name' => 'Croissant Pastry', 'price' => 22000, 'category_id' => $catPastry->id, 'stock' => 25, 'image' => '/images/products/croissant_pastry.png'],
            ['name' => 'Chocolate Muffin', 'price' => 18000, 'category_id' => $catPastry->id, 'stock' => 35, 'image' => null],
            ['name' => 'Blueberry Cheesecake', 'price' => 35000, 'category_id' => $catPastry->id, 'stock' => 15, 'image' => null],
        ];

        foreach ($products as $prod) {
            Product::updateOrCreate(['name' => $prod['name']], $prod);
        }

        // 4. Seed some Orders for Reports (Last 7 days)
        for ($i = 0; $i < 20; $i++) {
            $date = Carbon::now()->subDays(rand(0, 7))->subHours(rand(0, 23));
            $order = Order::create([
                'local_id' => 'SEED-' . $i . '-' . time(),
                'total_amount' => 0,
                'status' => 'completed',
                'created_at' => $date,
                'updated_at' => $date,
            ]);

            $itemsCount = rand(1, 4);
            $total = 0;
            $selectedProducts = Product::inRandomOrder()->take($itemsCount)->get();

            foreach ($selectedProducts as $p) {
                $qty = rand(1, 3);
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $p->id,
                    'quantity' => $qty,
                    'price' => $p->price,
                    'created_at' => $date,
                    'updated_at' => $date,
                ]);
                $total += ($p->price * $qty);
            }

            $order->update(['total_amount' => $total]);
        }
    }
}
