@extends('layouts.app')

@section('title', 'Semua Data - Keilora')

@section('content')
<div class="p-6 space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">📋 Semua Data</h1>
            <p class="text-gray-500 mt-1">Lihat semua data bisnis Anda</p>
        </div>
        <a href="{{ route('analytics.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg font-medium hover:bg-gray-300 transition">
            ← Kembali ke Dashboard
        </a>
    </div>

    <!-- Tabs -->
    <div class="border-b border-gray-200">
        <nav class="-mb-px flex space-x-8">
            <button onclick="showTab('orders')" id="tab-orders" class="tab-btn border-b-2 border-purple-500 text-purple-600 py-4 px-1 text-sm font-medium whitespace-nowrap">
                Pesanan ({{ $orders->count() }})
            </button>
            <button onclick="showTab('products')" id="tab-products" class="tab-btn border-b-2 border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 py-4 px-1 text-sm font-medium whitespace-nowrap">
                 Produk ({{ $products->count() }})
            </button>
            <button onclick="showTab('customers')" id="tab-customers" class="tab-btn border-b-2 border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 py-4 px-1 text-sm font-medium whitespace-nowrap">
                 Pelanggan ({{ $customers->count() }})
            </button>
        </nav>
    </div>

    <!-- Orders Tab -->
    <div id="content-orders" class="tab-content">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="text-left py-3 px-4 text-sm font-semibold text-gray-700">ID</th>
                            <th class="text-left py-3 px-4 text-sm font-semibold text-gray-700">Tanggal</th>
                            <th class="text-left py-3 px-4 text-sm font-semibold text-gray-700">Customer</th>
                            <th class="text-left py-3 px-4 text-sm font-semibold text-gray-700">Total</th>
                            <th class="text-left py-3 px-4 text-sm font-semibold text-gray-700">Status</th>
                            <th class="text-left py-3 px-4 text-sm font-semibold text-gray-700">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders as $order)
                        <tr class="border-b border-gray-100 hover:bg-gray-50">
                            <td class="py-3 px-4 font-medium">#{{ $order->id }}</td>
                            <td class="py-3 px-4">{{ $order->created_at->format('d M Y') }}</td>
                            <td class="py-3 px-4">{{ $order->customer->name ?? 'N/A' }}</td>
                            <td class="py-3 px-4 font-bold text-purple-600">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                            <td class="py-3 px-4">
                                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-{{ $order->status == 'completed' ? 'green' : ($order->status == 'cancelled' ? 'red' : 'yellow') }}-100 text-{{ $order->status == 'completed' ? 'green' : ($order->status == 'cancelled' ? 'red' : 'yellow') }}-700">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </td>
                            <td class="py-3 px-4">
                                <a href="{{ route('orders.show', $order->id) }}" class="text-purple-600 hover:text-purple-700 text-sm">Detail</a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-gray-500">Tidak ada data pesanan</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Products Tab -->
    <div id="content-products" class="tab-content hidden">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="text-left py-3 px-4 text-sm font-semibold text-gray-700">Produk</th>
                            <th class="text-left py-3 px-4 text-sm font-semibold text-gray-700">Kategori</th>
                            <th class="text-left py-3 px-4 text-sm font-semibold text-gray-700">Harga</th>
                            <th class="text-left py-3 px-4 text-sm font-semibold text-gray-700">Stok</th>
                            <th class="text-left py-3 px-4 text-sm font-semibold text-gray-700">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($products as $product)
                        <tr class="border-b border-gray-100 hover:bg-gray-50">
                            <td class="py-3 px-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
                                        <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-900">{{ $product->name }}</p>
                                        <p class="text-xs text-gray-500">SKU: {{ $product->sku ?? '-' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3 px-4">{{ $product->category }}</td>
                            <td class="py-3 px-4 font-bold text-purple-600">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                            <td class="py-3 px-4">
                                <span class="px-2 py-1 rounded-full text-sm {{ $product->stock > 10 ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                                    {{ $product->stock }}
                                </span>
                            </td>
                            <td class="py-3 px-4">
                                <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $product->status == 'active' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700' }}">
                                    {{ ucfirst($product->status) }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-gray-500">Tidak ada data produk</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Customers Tab -->
    <div id="content-customers" class="tab-content hidden">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="text-left py-3 px-4 text-sm font-semibold text-gray-700">Nama</th>
                            <th class="text-left py-3 px-4 text-sm font-semibold text-gray-700">Email</th>
                            <th class="text-left py-3 px-4 text-sm font-semibold text-gray-700">Telepon</th>
                            <th class="text-left py-3 px-4 text-sm font-semibold text-gray-700">Alamat</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($customers as $customer)
                        <tr class="border-b border-gray-100 hover:bg-gray-50">
                            <td class="py-3 px-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-purple-600 rounded-full flex items-center justify-center text-white font-bold">
                                        {{ strtoupper(substr($customer->name, 0, 1)) }}
                                    </div>
                                    <span class="font-medium text-gray-900">{{ $customer->name }}</span>
                                </div>
                            </td>
                            <td class="py-3 px-4">{{ $customer->email }}</td>
                            <td class="py-3 px-4">{{ $customer->phone ?? '-' }}</td>
                            <td class="py-3 px-4">{{ Str::limit($customer->address ?? '-', 50) }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="py-8 text-center text-gray-500">Tidak ada data pelanggan</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
function showTab(tab) {
    // Hide all contents
    document.querySelectorAll('.tab-content').forEach(el => el.classList.add('hidden'));
    
    // Show selected content
    document.getElementById('content-' + tab).classList.remove('hidden');
    
    // Update tab buttons
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.classList.remove('border-purple-500', 'text-purple-600');
        btn.classList.add('border-transparent', 'text-gray-500');
    });
    
    document.getElementById('tab-' + tab).classList.remove('border-transparent', 'text-gray-500');
    document.getElementById('tab-' + tab).classList.add('border-purple-500', 'text-purple-600');
}
</script>
@endsection