<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ShopSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Products
        $products = [
            ['name' => 'MacBook Pro 16"', 'category' => 'Electronics', 'price' => 2499.00, 'stock' => 50],
            ['name' => 'iPhone 15 Pro Case', 'category' => 'Electronics', 'price' => 49.00, 'stock' => 200],
            ['name' => 'Sony WH-1000XM5', 'category' => 'Electronics', 'price' => 399.00, 'stock' => 75],
            ['name' => 'iPad Air 256GB', 'category' => 'Electronics', 'price' => 749.00, 'stock' => 60],
            ['name' => 'Apple Watch Series 9', 'category' => 'Electronics', 'price' => 429.00, 'stock' => 80],
            ['name' => 'Cotton T-Shirt', 'category' => 'Fashion', 'price' => 25.00, 'stock' => 500],
            ['name' => 'Denim Jeans', 'category' => 'Fashion', 'price' => 60.00, 'stock' => 300],
            ['name' => 'Running Shoes', 'category' => 'Fashion', 'price' => 120.00, 'stock' => 150],
            ['name' => 'Coffee Maker', 'category' => 'Home & Living', 'price' => 85.00, 'stock' => 40],
            ['name' => 'Desk Lamp', 'category' => 'Home & Living', 'price' => 45.00, 'stock' => 100],
        ];

        foreach ($products as $product) {
            \App\Models\Product::create($product);
        }

        // Customers
        $customers = [
            ['name' => 'John Doe', 'email' => 'john@example.com', 'phone' => '555-0101'],
            ['name' => 'Jane Smith', 'email' => 'jane@example.com', 'phone' => '555-0102'],
            ['name' => 'Mike Johnson', 'email' => 'mike@example.com', 'phone' => '555-0103'],
            ['name' => 'Sarah Williams', 'email' => 'sarah@example.com', 'phone' => '555-0104'],
            ['name' => 'David Brown', 'email' => 'david@example.com', 'phone' => '555-0105'],
        ];

        foreach ($customers as $customer) {
            \App\Models\Customer::create($customer);
        }

        // Orders
        $statuses = ['pending', 'processing', 'shipped', 'delivered', 'cancelled'];
        $customers = \App\Models\Customer::all();
        $products = \App\Models\Product::all();

        for ($i = 1; $i <= 50; $i++) {
            $customer = $customers->random();
            $orderDate = now()->subDays(rand(0, 180));
            
            $order = \App\Models\Order::create([
                'order_number' => '#ORD-' . (1000 + $i),
                'customer_id' => $customer->id,
                'total_amount' => 0, // Will calculate
                'status' => $statuses[array_rand($statuses)],
                'order_date' => $orderDate,
            ]);

            // Add random product to order (conceptually, though we don't have order_items table yet, just updating total)
            // For simplicity in this demo, we just set a random total amount based on a random product
            $product = $products->random();
            $order->total_amount = $product->price * rand(1, 3);
            $order->save();
        }
    }
}
