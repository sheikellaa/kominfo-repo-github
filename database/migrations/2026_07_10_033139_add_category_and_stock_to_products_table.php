<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Cek apakah kolom category_id sudah ada sebelum menambahkannya
            if (!Schema::hasColumn('products', 'category_id')) {
                // Catatan: Jika di file asli Anda menggunakan $table->string('category_id'), 
                // silakan sesuaikan baris ini dengan tipe data aslinya.
                $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            }

            // Cek apakah kolom stock sudah ada sebelum menambahkannya
            if (!Schema::hasColumn('products', 'stock')) {
                $table->integer('stock')->default(0);
            }
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (Schema::hasColumn('products', 'stock')) {
                $table->dropColumn('stock');
            }
            if (Schema::hasColumn('products', 'category_id')) {
                $table->dropConstrainedForeignId('category_id');
            }
        });
    }
};