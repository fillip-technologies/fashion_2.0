<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class OrdersSeeder extends Seeder
{
    public function run()
    {
        $products = Product::all();
        $users = User::where('role', '!=', 'admin')->get();

        if ($products->isEmpty()) {
            $this->command->error("No products found to link orders to.");
            return;
        }

        // Clean existing test orders to reseed full 12-month data
        Order::where('order_number', 'LIKE', 'ORD-2026-%')->delete();

        $currentYear = 2026;
        $statuses = ['delivered', 'delivered', 'delivered', 'shipped', 'processing', 'confirmed', 'pending'];
        
        $customerList = [
            ['name' => 'Sophia Martinez', 'email' => 'sophia.m@gmail.com', 'phone' => '+1 (555) 234-5678', 'city' => 'New York, NY'],
            ['name' => 'James Wilson', 'email' => 'james.w@gmail.com', 'phone' => '+1 (555) 345-6789', 'city' => 'Chicago, IL'],
            ['name' => 'Emma Watson', 'email' => 'emma.w@example.com', 'phone' => '+1 (555) 456-7890', 'city' => 'Los Angeles, CA'],
            ['name' => 'Liam Brown', 'email' => 'liam.b@example.com', 'phone' => '+1 (555) 567-8901', 'city' => 'Houston, TX'],
            ['name' => 'Olivia Taylor', 'email' => 'olivia.t@example.com', 'phone' => '+1 (555) 678-9012', 'city' => 'Miami, FL'],
            ['name' => 'Noah Davis', 'email' => 'noah.d@example.com', 'phone' => '+1 (555) 789-0123', 'city' => 'Seattle, WA'],
            ['name' => 'Ava Miller', 'email' => 'ava.m@example.com', 'phone' => '+1 (555) 890-1234', 'city' => 'San Francisco, CA'],
            ['name' => 'Ethan Anderson', 'email' => 'ethan.a@example.com', 'phone' => '+1 (555) 901-2345', 'city' => 'Boston, MA'],
        ];

        // Monthly target revenue pattern for 12 months
        $monthlyTargets = [
            1  => 3200, // Jan
            2  => 4500, // Feb
            3  => 6200, // Mar
            4  => 5800, // Apr
            5  => 7400, // May
            6  => 16998,// Jun
            7  => 8900, // Jul
            8  => 9500, // Aug
            9  => 11200,// Sep
            10 => 13400,// Oct
            11 => 15800,// Nov
            12 => 18500 // Dec
        ];

        $orderCount = 0;

        foreach ($monthlyTargets as $month => $targetAmount) {
            // Generate 2 to 4 orders per month to reach revenue targets
            $numOrdersInMonth = rand(2, 4);
            $amountPerOrder = round($targetAmount / $numOrdersInMonth, 2);

            for ($i = 0; $i < $numOrdersInMonth; $i++) {
                $orderCount++;
                $cust = $customerList[array_rand($customerList)];
                $user = $users->count() > 0 ? $users->random() : null;
                $status = $statuses[array_rand($statuses)];
                
                $day = rand(1, 28);
                $createdAt = Carbon::create($currentYear, $month, $day, rand(9, 20), rand(0, 59));

                $subtotal = round($amountPerOrder * 0.85, 2);
                $tax = round($subtotal * 0.08, 2);
                $shipping = 15.00;
                $discount = 0.00;
                $total = $subtotal + $tax + $shipping;

                $order = Order::create([
                    'user_id' => $user ? $user->id : null,
                    'order_number' => 'ORD-2026-' . sprintf('%04d', $orderCount),
                    'subtotal' => $subtotal,
                    'shipping_charge' => $shipping,
                    'discount' => $discount,
                    'tax' => $tax,
                    'total_amount' => $total,
                    'status' => $status,
                    'customer_name' => $cust['name'],
                    'customer_email' => $cust['email'],
                    'customer_phone' => $cust['phone'],
                    'shipping_address' => '123 Fashion Blvd, ' . $cust['city'],
                    'created_at' => $createdAt,
                    'updated_at' => $createdAt,
                ]);

                // Create 1-2 order items per order
                $numItems = rand(1, 2);
                for ($j = 0; $j < $numItems; $j++) {
                    $product = $products->random();
                    $qty = rand(1, 2);
                    $price = round($subtotal / $numItems / $qty, 2);

                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $product->id,
                        'price' => $price,
                        'quantity' => $qty,
                        'total' => $price * $qty,
                        'created_at' => $createdAt,
                        'updated_at' => $createdAt,
                    ]);
                }
            }
        }

        $this->command->info("Successfully seeded " . $orderCount . " orders across all 12 months!");
    }
}
