@extends('layouts.app')

@section('title', 'Produk - Keilora')

@section('content')
<!-- Notifikasi Sukses/Error -->
@if(session('success'))
<div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-xl flex items-center justify-between shadow-sm">
    <div class="flex items-center gap-3">
        <div class="flex-shrink-0 w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
        </div>
        <div>
            <p class="font-semibold">Berhasil!</p>
            <p class="text-sm">{{ session('success') }}</p>
        </div>
    </div>
    <button onclick="this.parentElement.remove()" class="text-green-700 hover:text-green-900 transition p-2 hover:bg-green-100 rounded-lg">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
        </svg>
    </button>
</div>
@endif

@if(session('error'))
<div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl flex items-center justify-between shadow-sm">
    <div class="flex items-center gap-3">
        <div class="flex-shrink-0 w-10 h-10 bg-red-100 rounded-full flex items-center justify-center">
            <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </div>
        <div>
            <p class="font-semibold">Gagal!</p>
            <p class="text-sm">{{ session('error') }}</p>
        </div>
    </div>
    <button onclick="this.parentElement.remove()" class="text-red-700 hover:text-red-900 transition p-2 hover:bg-red-100 rounded-lg">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
        </svg>
    </button>
</div>
@endif

<!-- Auto-hide notifikasi setelah 5 detik -->
<script>
    setTimeout(function() {
        const alerts = document.querySelectorAll('.mb-6.p-4');
        alerts.forEach(function(alert) {
            alert.style.transition = 'opacity 0.5s ease';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 500);
        });
    }, 5000);
</script>

<div class="flex items-center justify-between mb-8">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Produk</h1>
        <p class="text-gray-500 mt-1">Kelola katalog produk Anda</p>
    </div>
    <a href="{{ route('products.create') }}" class="flex items-center gap-2 px-4 py-2.5 bg-purple-600 hover:bg-purple-700 text-white font-medium rounded-xl transition shadow-lg shadow-purple-500/30">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        Tambah Produk
    </a>
</div>

<!-- Products Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
    @forelse($products as $product)
    <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden hover:shadow-lg transition group">
        <div class="relative">
            <!-- Product Image -->
            <div class="h-48 overflow-hidden bg-gray-100">
                @php
                    // Fallback gambar berdasarkan kata pada nama produk. Gambar
                    // yang diunggah saat menambah/mengubah produk tetap dipakai
                    // terlebih dahulu.
                    $imageMap = [
                        'laptop' => 'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=800&h=500&fit=crop',
                        'notebook' => 'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=800&h=500&fit=crop',
                        'mousepad' => 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=800&h=500&fit=crop',
                        'mouse' => 'https://images.unsplash.com/photo-1527814050087-3793815479db?w=800&h=500&fit=crop',
                        'keyboard' => 'https://images.unsplash.com/photo-1587829741301-dc798b83add3?w=800&h=500&fit=crop',
                        'monitor' => 'https://images.unsplash.com/photo-1527443224154-c4a3942d3acf?w=800&h=500&fit=crop',
                        'headset' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=800&h=500&fit=crop',
                        'headphone' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=800&h=500&fit=crop',
                        'webcam' => 'https://images.unsplash.com/photo-1587825140708-dfaf72ae4b04?w=800&h=500&fit=crop',
                        'usb hub' => 'https://images.unsplash.com/photo-1625842268584-8f3296236761?w=800&h=500&fit=crop',
                        'hub' => 'https://images.unsplash.com/photo-1625842268584-8f3296236761?w=800&h=500&fit=crop',
                        'stand' => 'https://images.unsplash.com/photo-1527864550417-7fd91fc51a46?w=800&h=500&fit=crop',
                        'cable' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=800&h=500&fit=crop',
                        'kabel' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=800&h=500&fit=crop',
                    ];
                    
                    // Default images berdasarkan kategori
                    $categoryImages = [
                        'Elektronik' => 'https://images.unsplash.com/photo-1498049794561-7780e7231661?w=400&h=300&fit=crop',
                        'Fashion' => 'https://images.unsplash.com/photo-1445205170230-053b83016050?w=400&h=300&fit=crop',
                        'Makanan' => 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=400&h=300&fit=crop',
                        'Minuman' => 'https://images.unsplash.com/photo-1544145945-f90425340c7e?w=400&h=300&fit=crop',
                    ];
                    
                    $nameImage = null;
                    $productName = strtolower($product->name);
                    foreach ($imageMap as $keyword => $url) {
                        if (str_contains($productName, $keyword)) {
                            $nameImage = $url;
                            break;
                        }
                    }

                    // Urutan gambar: unggahan produk, nama produk, kategori,
                    // lalu gambar umum bila tidak ada kecocokan.
                    $imageUrl = $product->image
                        ? asset('storage/' . $product->image)
                        : ($nameImage ?? ($categoryImages[$product->category] ?? 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=800&h=500&fit=crop'));
                @endphp
                
                <img src="{{ $imageUrl }}" 
                     alt="{{ $product->name }}" 
                     class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                
                <!-- Status Badge -->
                <span class="absolute top-3 right-3 px-3 py-1 text-xs font-semibold {{ $product->stock > 10 ? 'text-green-700 bg-green-100' : 'text-yellow-700 bg-yellow-100' }} rounded-full">
                    {{ $product->stock > 10 ? 'Tersedia' : 'Stok Menipis' }}
                </span>
            </div>
        </div>
        
        <div class="p-5">
            <h3 class="font-bold text-gray-900 mb-2">{{ $product->name }}</h3>
            <p class="text-sm text-gray-500 mb-4 line-clamp-2">{{ $product->description ?? 'Tidak ada deskripsi' }}</p>
            
            <div class="flex items-center justify-between">
                <p class="text-lg font-bold text-purple-600">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                <div class="flex items-center gap-2">
                    <!-- Edit Button -->
                    <a href="{{ route('products.edit', $product->id) }}" 
                       class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition"
                       title="Edit Produk">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                    </a>
                    
                    <!-- Delete Button (TANPA KONFIRMASI) -->
                    <form action="{{ route('products.destroy', $product->id) }}" 
                          method="POST" 
                          class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition"
                                title="Hapus Produk">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
            
            <div class="mt-3 pt-3 border-t border-gray-100">
                <p class="text-xs text-gray-500">Stok: <span class="font-semibold">{{ $product->stock }}</span> | SKU: {{ $product->sku ?? '-' }}</p>
            </div>
        </div>
    </div>
    @empty
    <div class="col-span-4 text-center py-12">
        <svg class="w-16 h-16 text-gray-400 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
        </svg>
        <p class="text-gray-500 mt-4">Belum ada produk</p>
        <a href="{{ route('products.create') }}" class="inline-block mt-4 px-6 py-3 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition">
            Tambah Produk Pertama
        </a>
    </div>
    @endforelse
</div>
@endsection
