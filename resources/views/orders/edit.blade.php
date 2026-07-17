@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Edit Pesanan</h1>
        <a href="{{ route('orders.show', $order->id) }}" 
           class="px-4 py-2 text-gray-600 hover:text-gray-800 transition">
            ← Kembali
        </a>
    </div>

    @if($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('orders.update', $order->id) }}" method="POST" class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        @csrf
        @method('PUT')

        <div class="mb-6">
            <label for="customer_id" class="block text-sm font-medium text-gray-700 mb-2">Pelanggan</label>
            <select name="customer_id" id="customer_id" required
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                <option value="">Pilih Pelanggan</option>
                @foreach($customers as $customer)
                    <option value="{{ $customer->id }}" {{ old('customer_id', $order->customer_id) == $customer->id ? 'selected' : '' }}>
                        {{ $customer->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">Produk</label>
            <div id="products-container">
                @foreach($order->items as $index => $item)
                    <div class="product-item mb-4 p-4 border border-gray-200 rounded-lg">
                        <div class="grid grid-cols-12 gap-4">
                            <div class="col-span-6">
                                <select name="products[{{ $index }}][product_id]" required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 product-select"
                                    onchange="updateProductPrice(this)">
                                    <option value="">Pilih Produk</option>
                                    @foreach($products as $product)
                                        <option value="{{ $product->id }}" 
                                                data-price="{{ $product->price }}"
                                                {{ old('products.' . $index . '.product_id', $item->product_id) == $product->id ? 'selected' : '' }}>
                                            {{ $product->name }} - Rp {{ number_format($product->price, 0, ',', '.') }}
                                        </option>
                                    @endforeach
                                </select>
                                <input type="hidden" name="products[{{ $index }}][price]" 
                                       class="product-price" 
                                       value="{{ old('products.' . $index . '.price', $item->price) }}">
                            </div>
                            <div class="col-span-3">
                                <input type="number" name="products[{{ $index }}][quantity]" 
                                    value="{{ old('products.' . $index . '.quantity', $item->quantity) }}"
                                    min="1" required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 quantity-input"
                                    onchange="updateTotal()" placeholder="Jumlah">
                            </div>
                            <div class="col-span-3">
                                <button type="button" onclick="removeProduct(this)"
                                    class="w-full py-2 px-4 bg-red-500 text-white rounded-lg hover:bg-red-600 transition">
                                    Hapus
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <button type="button" onclick="addProduct()"
                class="w-full py-2 px-4 border-2 border-dashed border-purple-300 text-purple-600 rounded-lg hover:bg-purple-50 transition">
                + Tambah Produk
            </button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
                <label for="shipping_cost" class="block text-sm font-medium text-gray-700 mb-2">Ongkos Kirim (Rp)</label>
                <input type="number" name="shipping_cost" id="shipping_cost"
                    value="{{ old('shipping_cost', $order->shipping_cost ?? 0) }}" min="0"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
            </div>

            <div>
                <label for="discount" class="block text-sm font-medium text-gray-700 mb-2">Diskon (Rp)</label>
                <input type="number" name="discount" id="discount"
                    value="{{ old('discount', $order->discount ?? 0) }}" min="0"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
                <label for="payment_method" class="block text-sm font-medium text-gray-700 mb-2">Metode Pembayaran</label>
                <select name="payment_method" id="payment_method"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                    <option value="">Pilih Metode</option>
                    <option value="transfer" {{ old('payment_method', $order->payment_method) == 'transfer' ? 'selected' : '' }}>Transfer Bank</option>
                    <option value="cod" {{ old('payment_method', $order->payment_method) == 'cod' ? 'selected' : '' }}>COD (Bayar di Tempat)</option>
                    <option value="qris" {{ old('payment_method', $order->payment_method) == 'qris' ? 'selected' : '' }}>QRIS</option>
                </select>
            </div>

            <div>
                <label for="payment_status" class="block text-sm font-medium text-gray-700 mb-2">Status Pembayaran</label>
                <select name="payment_status" id="payment_status"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                    <option value="pending" {{ old('payment_status', $order->payment_status) == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="paid" {{ old('payment_status', $order->payment_status) == 'paid' ? 'selected' : '' }}>Lunas</option>
                    <option value="failed" {{ old('payment_status', $order->payment_status) == 'failed' ? 'selected' : '' }}>Gagal</option>
                </select>
            </div>
        </div>

        <div class="mb-6">
            <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Status Pesanan</label>
            <select name="status" id="status" required
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                <option value="menunggu_pembayaran" {{ old('status', $order->status) == 'menunggu_pembayaran' ? 'selected' : '' }}>Menunggu Pembayaran</option>
                <option value="diproses" {{ old('status', $order->status) == 'diproses' ? 'selected' : '' }}>Diproses</option>
                <option value="dikirim" {{ old('status', $order->status) == 'dikirim' ? 'selected' : '' }}>Dikirim</option>
                <option value="selesai" {{ old('status', $order->status) == 'selesai' ? 'selected' : '' }}>Selesai</option>
                <option value="dibatalkan" {{ old('status', $order->status) == 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
            </select>
        </div>

        <div class="mb-6">
            <label for="shipping_address" class="block text-sm font-medium text-gray-700 mb-2">Alamat Pengiriman</label>
            <textarea name="shipping_address" id="shipping_address" rows="3"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
                placeholder="Masukkan alamat pengiriman...">{{ old('shipping_address', $order->shipping_address) }}</textarea>
        </div>

        <div class="mb-6">
            <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">Catatan</label>
            <textarea name="notes" id="notes" rows="2"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
                placeholder="Catatan tambahan...">{{ old('notes', $order->notes) }}</textarea>
        </div>

        <div class="mb-6 p-4 bg-purple-50 rounded-lg">
            <div class="flex justify-between items-center">
                <span class="text-lg font-semibold text-gray-700">Total:</span>
                <span id="total-display" class="text-2xl font-bold text-purple-600">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
            </div>
        </div>

        <div class="flex gap-4">
            <button type="submit"
                class="flex-1 py-3 px-4 bg-purple-600 text-white font-semibold rounded-lg hover:bg-purple-700 transition">
                Update Pesanan
            </button>
            <a href="{{ route('orders.show', $order->id) }}"
                class="flex-1 py-3 px-4 bg-gray-200 text-gray-700 font-semibold rounded-lg hover:bg-gray-300 transition text-center">
                Batal
            </a>
        </div>
    </form>
</div>

<script>
let productCount = {{ $order->items->count() }};

function addProduct() {
    const container = document.getElementById('products-container');
    const html = `
        <div class="product-item mb-4 p-4 border border-gray-200 rounded-lg">
            <div class="grid grid-cols-12 gap-4">
                <div class="col-span-6">
                    <select name="products[${productCount}][product_id]" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 product-select"
                        onchange="updateProductPrice(this)">
                        <option value="">Pilih Produk</option>
                        @foreach($products as $product)
                            <option value="{{ $product->id }}" data-price="{{ $product->price }}">
                                {{ $product->name }} - Rp {{ number_format($product->price, 0, ',', '.') }}
                            </option>
                        @endforeach
                    </select>
                    <input type="hidden" name="products[${productCount}][price]" class="product-price" value="0">
                </div>
                <div class="col-span-3">
                    <input type="number" name="products[${productCount}][quantity]" value="1" min="1" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 quantity-input"
                        onchange="updateTotal()" placeholder="Jumlah">
                </div>
                <div class="col-span-3">
                    <button type="button" onclick="removeProduct(this)"
                        class="w-full py-2 px-4 bg-red-500 text-white rounded-lg hover:bg-red-600 transition">
                        Hapus
                    </button>
                </div>
            </div>
        </div>
    `;
    container.insertAdjacentHTML('beforeend', html);
    productCount++;
}

function removeProduct(button) {
    button.closest('.product-item').remove();
    updateTotal();
}

function updateProductPrice(select) {
    const selectedOption = select.options[select.selectedIndex];
    const price = selectedOption.dataset.price || 0;
    const hiddenPriceInput = select.parentElement.querySelector('.product-price');
    hiddenPriceInput.value = price;
    updateTotal();
}

function updateTotal() {
    document.querySelectorAll('.product-select').forEach(select => {
        updateProductPrice(select);
    });

    let subtotal = 0;
    document.querySelectorAll('.product-item').forEach(item => {
        const priceInput = item.querySelector('.product-price');
        const quantityInput = item.querySelector('.quantity-input');
        const price = parseFloat(priceInput.value) || 0;
        const quantity = parseInt(quantityInput.value) || 0;
        subtotal += price * quantity;
    });

    const shippingCost = parseFloat(document.getElementById('shipping_cost').value) || 0;
    const discount = parseFloat(document.getElementById('discount').value) || 0;
    const total = subtotal + shippingCost - discount;

    document.getElementById('total-display').textContent = 'Rp ' + total.toLocaleString('id-ID');
}

document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.product-select').forEach(select => {
        updateProductPrice(select);
    });
    updateTotal();
});
</script>
@endsection