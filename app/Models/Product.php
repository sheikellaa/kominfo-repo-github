<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'category',
        'price',
        'stock',
        'sku',
        'description',
        'image',
        'status',
    ];

    /**
     * Casting tipe data agar lebih aman dan konsisten
     */
    protected $casts = [
        'price' => 'decimal:2',
        'stock' => 'integer',
        'status' => 'boolean', // Atau 'string' jika status Anda berupa teks (aktif/nonaktif)
    ];

    /**
     * Relasi ke OrderItem (Satu produk bisa ada di banyak item pesanan)
     */
    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Kurangi stok produk
     */
    public function reduceStock(int $quantity): bool
    {
        if ($this->stock >= $quantity) {
            $this->decrement('stock', $quantity);
            return true;
        }
        return false;
    }

    /**
     * Tambah stok produk
     */
    public function addStock(int $quantity): void
    {
        $this->increment('stock', $quantity);
    }

    /**
     * Cek apakah stok tersedia
     */
    public function hasStock(int $quantity = 1): bool
    {
        return $this->stock >= $quantity;
    }

    /**
     * Get stok status label (Accessor)
     * Bisa dipanggil di blade sebagai: $product->stock_status
     */
    public function getStockStatusAttribute(): string
    {
        if ($this->stock == 0) {
            return 'Habis';
        } elseif ($this->stock < 5) {
            return 'Menipis';
        }
        return 'Tersedia';
    }
}