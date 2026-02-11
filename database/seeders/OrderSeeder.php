<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use App\Models\Cashier;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class OrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get existing data
        $users = User::all();
        $cashiers = Cashier::all();
        $products = Product::all();

        if ($users->isEmpty() || $cashiers->isEmpty() || $products->isEmpty()) {
            return; // Skip if no related data exists
        }

        // Sample orders with dates spread over the past week
        $orders = [
            [
                'user_id' => $users->first()->id,
                'cashier_id' => $cashiers->first()->id,
                'payment_method' => 'Cash',
                'status' => 'completed',
                'items' => [
                    ['product_id' => $products->where('name', 'Espresso')->first()?->id ?? 1, 'quantity' => 2, 'unit_price' => 2.50],
                    ['product_id' => $products->where('name', 'Croissant')->first()?->id ?? 4, 'quantity' => 1, 'unit_price' => 3.00],
                ],
                'created_at' => Carbon::now()->subDays(3),
            ],
            [
                'user_id' => $users->last()->id,
                'cashier_id' => $cashiers->last()->id,
                'payment_method' => 'Card',
                'status' => 'completed',
                'items' => [
                    ['product_id' => $products->where('name', 'Cappuccino')->first()?->id ?? 2, 'quantity' => 1, 'unit_price' => 3.50],
                    ['product_id' => $products->where('name', 'Latte')->first()?->id ?? 3, 'quantity' => 1, 'unit_price' => 4.00],
                    ['product_id' => $products->where('name', 'Blueberry Muffin')->first()?->id ?? 6, 'quantity' => 2, 'unit_price' => 4.50],
                ],
                'created_at' => Carbon::now()->subDays(2),
            ],
            [
                'user_id' => $users->first()->id,
                'cashier_id' => $cashiers->skip(1)->first()?->id ?? $cashiers->first()->id,
                'payment_method' => 'Cash',
                'status' => 'completed',
                'items' => [
                    ['product_id' => $products->where('name', 'Cheese Sandwich')->first()?->id ?? 8, 'quantity' => 2, 'unit_price' => 6.00],
                    ['product_id' => $products->where('name', 'Orange Juice')->first()?->id ?? 10, 'quantity' => 2, 'unit_price' => 3.50],
                ],
                'created_at' => Carbon::now()->subDay(),
            ],
            [
                'user_id' => $users->skip(1)->first()?->id ?? $users->first()->id,
                'cashier_id' => $cashiers->first()->id,
                'payment_method' => 'Mobile',
                'status' => 'completed',
                'items' => [
                    ['product_id' => $products->where('name', 'Americano')->first()?->id ?? 4, 'quantity' => 1, 'unit_price' => 2.75],
                    ['product_id' => $products->where('name', 'Baguette')->first()?->id ?? 7, 'quantity' => 1, 'unit_price' => 2.50],
                ],
                'created_at' => Carbon::now(),
            ],
        ];

        foreach ($orders as $orderData) {
            $items = $orderData['items'];
            unset($orderData['items']);

            // Calculate totals
            $subtotal = 0;
            foreach ($items as $item) {
                if (!isset($item['product_id']) || !$item['product_id']) {
                    continue;
                }
                $subtotal += $item['unit_price'] * $item['quantity'];
            }
            $tax = $subtotal * 0.10;
            $total = $subtotal + $tax;

            $orderData['total_amount'] = $total;
            $orderData['tax_amount'] = $tax;

            // Create order
            $order = Order::create($orderData);

            // Create order items
            foreach ($items as $item) {
                if (!isset($item['product_id']) || !$item['product_id']) {
                    continue;
                }
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'subtotal' => $item['unit_price'] * $item['quantity'],
                ]);
            }
        }
    }
}
