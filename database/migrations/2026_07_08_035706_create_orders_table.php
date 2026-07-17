<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            
            // Nomor pesanan unik (ORD-20260714-XXXXX)
            $table->string('order_number')->unique();
            
            // Relasi ke customer
            $table->foreignId('customer_id')->constrained()->onDelete('cascade');
            
            // Perhitungan harga
            $table->decimal('subtotal', 12, 2)->default(0);
            $table->decimal('shipping_cost', 12, 2)->default(0);
            $table->decimal('discount', 12, 2)->default(0);
            $table->decimal('total', 12, 2)->default(0);
            
            // Pembayaran
            $table->string('payment_method')->default('transfer');
            $table->enum('payment_status', ['pending', 'paid', 'failed'])->default('pending');
            
            // Pengiriman
            $table->text('shipping_address')->nullable();
            
            // Catatan tambahan
            $table->text('notes')->nullable();
            
            // Status pesanan (sesuai dengan validasi di OrderController)
            $table->enum('status', [
                'menunggu_pembayaran',
                'diproses',
                'dikirim',
                'selesai',
                'dibatalkan'
            ])->default('menunggu_pembayaran');
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};