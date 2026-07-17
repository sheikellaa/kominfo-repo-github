<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Customer;
use App\Models\Product;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with(['customer', 'items.product']);
        
        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }
        
        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('order_number', 'like', '%' . $request->search . '%')
                  ->orWhereHas('customer', function($q) use ($request) {
                      $q->where('name', 'like', '%' . $request->search . '%');
                  });
            });
        }
        
        $orders = $query->orderBy('created_at', 'desc')->paginate(10);
        
        return view('orders.index', compact('orders'));
    }

    public function create()
    {
        $customers = Customer::all();
        $products = Product::where('stock', '>', 0)->get();
        return view('orders.create', compact('customers', 'products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'shipping_cost' => 'nullable|numeric|min:0',
            'discount' => 'nullable|numeric|min:0',
            'payment_method' => 'nullable|string|max:255',
            'payment_status' => 'nullable|in:pending,paid,failed',
            'shipping_address' => 'nullable|string',
            'notes' => 'nullable|string',
            'status' => 'required|in:menunggu_pembayaran,diproses,dikirim,selesai,dibatalkan',
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.quantity' => 'required|integer|min:1',
            'products.*.price' => 'required|numeric|min:0',
        ]);

        // CEK STOK SEBELUM MEMBUAT PESANAN
        foreach ($validated['products'] as $productData) {
            $product = Product::find($productData['product_id']);
            if (!$product) {
                return back()->withErrors(['products' => 'Produk tidak ditemukan.'])->withInput();
            }
            if ($product->stock < $productData['quantity']) {
                return back()->withErrors([
                    'products' => "Stok produk '{$product->name}' tidak mencukupi. Stok tersedia: {$product->stock}, diminta: {$productData['quantity']}"
                ])->withInput();
            }
        }

        // Gunakan DB Transaction untuk keamanan
        DB::transaction(function () use ($validated) {
            $orderNumber = 'ORD-' . date('Ymd') . '-' . strtoupper(uniqid());

            $subtotal = 0;
            foreach ($validated['products'] as $productData) {
                $product = Product::find($productData['product_id']);
                $subtotal += $product->price * $productData['quantity'];
            }

            $shippingCost = $validated['shipping_cost'] ?? 0;
            $discount = $validated['discount'] ?? 0;
            $total = $subtotal + $shippingCost - $discount;

            $order = Order::create([
                'order_number' => $orderNumber,
                'customer_id' => $validated['customer_id'],
                'subtotal' => $subtotal,
                'shipping_cost' => $shippingCost,
                'discount' => $discount,
                'total' => $total,
                'payment_method' => $validated['payment_method'] ?? 'transfer',
                'payment_status' => $validated['payment_status'] ?? 'pending',
                'shipping_address' => $validated['shipping_address'] ?? '',
                'notes' => $validated['notes'] ?? '',
                'status' => $validated['status'],
            ]);

            // Buat order items DAN KURANGI STOK
            foreach ($validated['products'] as $productData) {
                $product = Product::find($productData['product_id']);
                
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $productData['product_id'],
                    'quantity' => $productData['quantity'],
                    'price' => $product->price,
                    'subtotal' => $product->price * $productData['quantity'],
                ]);

                // KURANGI STOK PRODUK
                $product->reduceStock($productData['quantity']);
            }
        });

        return redirect()->route('orders.index')->with('success', 'Pesanan berhasil ditambahkan! Stok produk sudah dikurangi.');
    }

    public function show($id)
    {
        $order = Order::with(['customer', 'items.product'])->findOrFail($id);
        return view('orders.show', compact('order'));
    }

    public function edit($id)
    {
        $order = Order::with(['customer', 'items.product'])->findOrFail($id);
        $customers = Customer::all();
        $products = Product::all();
        return view('orders.edit', compact('order', 'customers', 'products'));
    }

    public function update(Request $request, $id)
    {
        $order = Order::with('items')->findOrFail($id);
        
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'shipping_cost' => 'nullable|numeric|min:0',
            'discount' => 'nullable|numeric|min:0',
            'payment_method' => 'nullable|string|max:255',
            'payment_status' => 'nullable|in:pending,paid,failed',
            'shipping_address' => 'nullable|string',
            'notes' => 'nullable|string',
            'status' => 'required|in:menunggu_pembayaran,diproses,dikirim,selesai,dibatalkan',
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.quantity' => 'required|integer|min:1',
            'products.*.price' => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($order, $validated) {
            // KEMBALIKAN STOK LAMA
            foreach ($order->items as $oldItem) {
                $oldProduct = Product::find($oldItem->product_id);
                if ($oldProduct) {
                    $oldProduct->addStock($oldItem->quantity);
                }
            }

            // CEK STOK BARU
            foreach ($validated['products'] as $productData) {
                $product = Product::find($productData['product_id']);
                if (!$product) {
                    throw new \Exception('Produk tidak ditemukan.');
                }
                if ($product->stock < $productData['quantity']) {
                    throw new \Exception("Stok produk '{$product->name}' tidak mencukupi. Stok tersedia: {$product->stock}");
                }
            }

            // Hitung total
            $subtotal = 0;
            foreach ($validated['products'] as $productData) {
                $product = Product::find($productData['product_id']);
                $subtotal += $product->price * $productData['quantity'];
            }

            $shippingCost = $validated['shipping_cost'] ?? 0;
            $discount = $validated['discount'] ?? 0;
            $total = $subtotal + $shippingCost - $discount;

            // Update data order
            $updateData = [
                'customer_id' => $validated['customer_id'],
                'subtotal' => $subtotal,
                'shipping_cost' => $shippingCost,
                'discount' => $discount,
                'total' => $total,
                'status' => $validated['status'],
                'payment_method' => $validated['payment_method'] ?? $order->payment_method ?? 'transfer',
                'payment_status' => $validated['payment_status'] ?? $order->payment_status ?? 'pending',
                'shipping_address' => $validated['shipping_address'] ?? $order->shipping_address ?? '',
                'notes' => $validated['notes'] ?? $order->notes ?? '',
            ];

            $order->update($updateData);

            // Hapus items lama
            $order->items()->delete();

            // Buat items baru DAN KURANGI STOK
            foreach ($validated['products'] as $productData) {
                $product = Product::find($productData['product_id']);
                
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $productData['product_id'],
                    'quantity' => $productData['quantity'],
                    'price' => $product->price,
                    'subtotal' => $product->price * $productData['quantity'],
                ]);

                // Kurangi stok
                $product->reduceStock($productData['quantity']);
            }
        });

        return redirect()->route('orders.show', $order->id)->with('success', 'Pesanan berhasil diupdate! Stok sudah disesuaikan.');
    }

    public function destroy($id)
    {
        $order = Order::with('items')->findOrFail($id);

        DB::transaction(function () use ($order) {
            // KEMBALIKAN STOK PRODUK
            foreach ($order->items as $item) {
                $product = Product::find($item->product_id);
                if ($product) {
                    $product->addStock($item->quantity);
                }
            }

            // Hapus items dan order
            $order->items()->delete();
            $order->delete();
        });

        return redirect()->route('orders.index')->with('success', 'Pesanan berhasil dihapus! Stok produk sudah dikembalikan.');
    }
}