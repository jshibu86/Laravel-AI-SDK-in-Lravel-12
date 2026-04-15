<?php
namespace Database\Seeders;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\MenuItem;
use App\Models\User;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class OrderSeeder extends Seeder
{
    public function run()
    {
        $menuItems = MenuItem::all();
        $users     = User::all();

        $statuses        = ['pending', 'confirmed', 'preparing', 'ready', 'delivered', 'cancelled'];
        $orderTypes      = ['dine_in', 'takeaway', 'delivery'];
        $paymentMethods  = ['cash', 'card', 'online'];

        // Generate 200 orders over last 90 days
        for ($i = 1; $i <= 200; $i++) {

            $orderedAt  = Carbon::now()->subDays(rand(0, 90))->subHours(rand(0, 23));
            $status     = $statuses[array_rand($statuses)];
            $orderType  = $orderTypes[array_rand($orderTypes)];
            $payMethod  = $paymentMethods[array_rand($paymentMethods)];
            $isPaid     = in_array($status, ['delivered', 'ready']) ? 'paid' : 'unpaid';

            $order = Order::create([
                'user_id'        => $users->isNotEmpty() ? $users->random()->id : null,
                'order_number'   => 'ORD-' . str_pad($i, 5, '0', STR_PAD_LEFT),
                'status'         => $status,
                'order_type'     => $orderType,
                'payment_status' => $isPaid,
                'payment_method' => $isPaid === 'paid' ? $payMethod : null,
                'table_number'   => $orderType === 'dine_in' ? 'T' . rand(1, 20) : null,
                'customer_name'  => 'Customer ' . $i,
                'customer_phone' => '+1' . rand(1000000000, 9999999999),
                'subtotal'       => 0,
                'tax_amount'     => 0,
                'total_amount'   => 0,
                'ordered_at'     => $orderedAt,
                'delivered_at'   => $status === 'delivered' ? $orderedAt->addMinutes(rand(30, 90)) : null,
                'created_at'     => $orderedAt,
                'updated_at'     => $orderedAt,
            ]);

            // Add 1-5 items per order
            $selectedItems = $menuItems->random(rand(1, 5));
            $subtotal = 0;

            foreach ($selectedItems as $item) {
                $qty      = rand(1, 3);
                $itemSub  = $item->price * $qty;
                $subtotal += $itemSub;

                OrderItem::create([
                    'order_id'    => $order->id,
                    'menu_item_id'=> $item->id,
                    'item_name'   => $item->name,
                    'unit_price'  => $item->price,
                    'quantity'    => $qty,
                    'subtotal'    => $itemSub,
                ]);

                // Update menu item total_orders
                $item->increment('total_orders', $qty);
            }

            $tax   = round($subtotal * 0.05, 2);
            $total = $subtotal + $tax;

            $order->update([
                'subtotal'     => $subtotal,
                'tax_amount'   => $tax,
                'total_amount' => $total,
            ]);
        }
    }
}