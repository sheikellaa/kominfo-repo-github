<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number',
        'customer_id',
        'subtotal',
        'shipping_cost',
        'discount',
        'total',
        'payment_method',
        'payment_status',
        'shipping_address',
        'notes',
        'status',
    ];

    /**
     * Casting tipe data agar perhitungan uang lebih aman
     */
    protected $casts = [
        'subtotal' => 'decimal:2',
        'shipping_cost' => 'decimal:2',
        'discount' => 'decimal:2',
        'total' => 'decimal:2',
    ];

    /**
     * Relasi ke Customer
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * Relasi ke OrderItem (Detail produk dalam pesanan)
     */
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    // ==========================================
    // TAMBAHAN HELPER (Sangat Berguna untuk Blade)
    // ==========================================

    /**
     * Format total harga ke Rupiah
     * Cara pakai di Blade: {{ $order->formatted_total }}
     */
    public function getFormattedTotalAttribute(): string
    {
        return 'Rp ' . number_format($this->total, 0, ',', '.');
    }

    /**
     * Dapatkan warna badge Tailwind berdasarkan status pesanan
     * Cara pakai di Blade: {{ $order->status_color }}
     */
    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'menunggu_pembayaran' => 'bg-yellow-100 text-yellow-800 border-yellow-200',
            'diproses'            => 'bg-blue-100 text-blue-800 border-blue-200',
            'dikirim'             => 'bg-purple-100 text-purple-800 border-purple-200',
            'selesai'             => 'bg-green-100 text-green-800 border-green-200',
            'dibatalkan'          => 'bg-red-100 text-red-800 border-red-200',
            default               => 'bg-gray-100 text-gray-800 border-gray-200',
        };
    }

    /**
     * Dapatkan label status yang rapi (mengubah underscore jadi spasi & huruf kapital)
     * Cara pakai di Blade: {{ $order->status_label }}
     * Contoh output: "Menunggu Pembayaran"
     */
    public function getStatusLabelAttribute(): string
    {
        return ucwords(str_replace('_', ' ', $this->status));
    }

    /**
     * Dapatkan warna badge berdasarkan status pembayaran
     * Cara pakai di Blade: {{ $order->payment_status_color }}
     */
    public function getPaymentStatusColorAttribute(): string
    {
        return match($this->payment_status) {
            'paid'    => 'bg-green-100 text-green-800',
            'failed'  => 'bg-red-100 text-red-800',
            default   => 'bg-yellow-100 text-yellow-800', // pending
        };
    }
}