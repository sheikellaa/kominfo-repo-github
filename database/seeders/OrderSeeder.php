<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;

class OrderSeeder extends Seeder
{
    public function run()
    {
        // Buat customer
        $customer = Customer::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'phone' => '08123456789',
            'address' => 'Jl. Sudirman No. 123, Jakarta',
        ]);

        // Ambil produk yang sudah ada
        $product = Product::first();

        // Buat order
        $order = Order::create([
            'customer_id' => $customer->id,
            'subtotal' => 200000,
            'shipping_cost' => 15000,
            'discount' => 0,
            'total' => 215000,
            'payment_method' => 'Transfer Bank',
            'payment_status' => 'unpaid',
            'shipping_address' => 'Jl. Sudirman No. 123, Jakarta',
            'status' => 'pending',
        ]);

        // Buat order item
        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => 2,
            'price' => 100000,
        ]);

        $this->command->info('Order seeder berhasil dijalankan!');
    }
}