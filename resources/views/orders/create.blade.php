<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Tambah Pesanan - Keilora</title>
    
    <!-- Tailwind CSS CDN (Agar langsung tampil cantik tanpa npm run dev) -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            500: '#8b5cf6',
                            600: '#7c3aed',
                            700: '#6d28d9',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-50 font-sans antialiased">
    
    <div class="min-h-screen p-4 md:p-8">
        <div class="max-w-3xl mx-auto">
            
            <!-- Header -->
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h1 class="text-2xl md:text-3xl font-bold text-gray-900">Tambah Pesanan Baru</h1>
                    <p class="text-gray-500 text-sm mt-1">Isi detail pesanan di bawah ini</p>
                </div>
                <a href="{{ route('orders.index') }}" 
                   class="flex items-center gap-2 px-4 py-2 text-gray-600 bg-white border border-gray-200 rounded-lg hover:bg-gray-50 hover:text-gray-800 transition shadow-sm">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>

            <!-- Form -->
            <form action="{{ route('orders.store') }}" method="POST" class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 md:p-8">
                @csrf

                <!-- Pelanggan -->
                <div class="mb-6">
                    <label for="customer_id" class="block text-sm font-semibold text-gray-700 mb-2">
                        Pelanggan <span class="text-red-500">*</span>
                    </label>
                    <select 
                        name="customer_id" 
                        id="customer_id"
                        required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition bg-white"
                    >
                        <option value="">-- Pilih Pelanggan --</option>
                        @foreach($customers as $customer)
                            <option value="{{ $customer->id }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                                {{ $customer->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('customer_id')
                        <p class="text-red-500 text-xs mt-1 flex items-center gap-1">
                            <i class="fas fa-exclamation-circle"></i> {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Produk -->
                <div class="mb-6">
                    <label for="product_id" class="block text-sm font-semibold text-gray-700 mb-2">
                        Produk <span class="text-red-500">*</span>
                    </label>
                    <select 
                        name="product_id" 
                        id="product_id"
                        required
                        onchange="updateTotal()"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition bg-white"
                    >
                        <option value="">-- Pilih Produk --</option>
                        @foreach($products as $product)
                            <option value="{{ $product->id }}" 
                                    data-price="{{ $product->price }}"
                                    {{ old('product_id') == $product->id ? 'selected' : '' }}>
                                {{ $product->name }} - Rp {{ number_format($product->price, 0, ',', '.') }}
                            </option>
                        @endforeach
                    </select>
                    @error('product_id')
                        <p class="text-red-500 text-xs mt-1 flex items-center gap-1">
                            <i class="fas fa-exclamation-circle"></i> {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Quantity & Status (Grid 2 Kolom) -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <!-- Quantity -->
                    <div>
                        <label for="quantity" class="block text-sm font-semibold text-gray-700 mb-2">
                            Jumlah <span class="text-red-500">*</span>
                        </label>
                        <input 
                            type="number" 
                            name="quantity" 
                            id="quantity"
                            value="{{ old('quantity', 1) }}"
                            min="1"
                            onchange="updateTotal()"
                            oninput="updateTotal()"
                            required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition"
                        >
                        @error('quantity')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Status -->
                    <div>
                        <label for="status" class="block text-sm font-semibold text-gray-700 mb-2">
                            Status <span class="text-red-500">*</span>
                        </label>
                        <select 
                            name="status" 
                            id="status"
                            required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition bg-white"
                        >
                            <option value="menunggu" {{ old('status') == 'menunggu' ? 'selected' : '' }}>Menunggu Pembayaran</option>
                            <option value="diproses" {{ old('status') == 'diproses' ? 'selected' : '' }}>Diproses</option>
                            <option value="dikirim" {{ old('status') == 'dikirim' ? 'selected' : '' }}>Dikirim</option>
                            <option value="selesai" {{ old('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                            <option value="dibatalkan" {{ old('status') == 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                        </select>
                        @error('status')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Total -->
                <div class="mb-8 p-4 bg-brand-50 rounded-lg border border-brand-100">
                    <label for="total" class="block text-sm font-bold text-brand-700 mb-2">
                        Total Harga (Rp)
                    </label>
                    <input 
                        type="number" 
                        name="total" 
                        id="total"
                        value="{{ old('total', 0) }}"
                        readonly
                        required
                        class="w-full px-4 py-3 border border-brand-200 rounded-lg bg-white text-brand-700 font-bold text-lg focus:outline-none"
                    >
                    <p class="text-xs text-brand-600 mt-2">* Total dihitung otomatis berdasarkan Produk × Jumlah</p>
                    @error('total')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Buttons -->
                <div class="flex flex-col-reverse md:flex-row gap-4">
                    <a href="{{ route('orders.index') }}" 
                       class="flex-1 py-3 px-4 bg-gray-100 text-gray-700 font-semibold rounded-lg hover:bg-gray-200 transition text-center border border-gray-200">
                        Batal
                    </a>
                    <button type="submit" 
                            class="flex-1 py-3 px-4 bg-brand-600 text-white font-semibold rounded-lg hover:bg-brand-700 transition shadow-lg shadow-brand-500/30 flex items-center justify-center gap-2">
                        <i class="fas fa-save"></i> Simpan Pesanan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- JavaScript untuk Hitung Total Otomatis -->
    <script>
        function updateTotal() {
            const productSelect = document.getElementById('product_id');
            const quantityInput = document.getElementById('quantity');
            const totalInput = document.getElementById('total');
            
            const selectedOption = productSelect.options[productSelect.selectedIndex];
            const price = parseFloat(selectedOption.dataset.price) || 0;
            const quantity = parseInt(quantityInput.value) || 0;
            
            const total = price * quantity;
            totalInput.value = total;
        }

        // Jalankan saat halaman pertama kali dimuat (jika ada old input)
        document.addEventListener('DOMContentLoaded', function() {
            updateTotal();
        });
    </script>
</body>
</html>