<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Product;
use App\Models\Customer;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AnalyticsController extends Controller
{
    public function index(Request $request)
    {
        $period = $request->get('period', 30); // Default 30 hari
        
        // Statistik Utama
        $totalRevenue = Order::where('status', '!=', 'cancelled')->sum('total');
        $totalOrders = Order::count();
        $totalCustomers = Customer::count();
        
        // Tingkat konversi (customer / visitors estimate)
        $conversionRate = $totalCustomers > 0 ? round(($totalOrders / ($totalCustomers * 2)) * 100, 1) : 0;
        
        // Perbandingan bulan lalu
        $lastMonthRevenue = Order::where('status', '!=', 'cancelled')
            ->whereMonth('created_at', Carbon::now()->subMonth()->month)
            ->sum('total');
        $revenueChange = $lastMonthRevenue > 0 
            ? round((($totalRevenue - $lastMonthRevenue) / $lastMonthRevenue) * 100, 1) 
            : 100;
        
        // Data grafik pendapatan per bulan (6 bulan terakhir)
        $revenueData = [];
        $revenueLabels = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $revenueLabels[] = $date->format('M');
            $revenueData[] = (int) Order::where('status', '!=', 'cancelled')
                ->whereMonth('created_at', $date->month)
                ->whereYear('created_at', $date->year)
                ->sum('total') / 1000000; // Dalam jutaan
        }
        
        // Data grafik pesanan per hari (7 hari terakhir)
        $ordersData = [];
        $ordersLabels = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $ordersLabels[] = $date->format('D');
            $ordersData[] = Order::whereDate('created_at', $date)->count();
        }
        
        // Top 5 Produk Terlaris
        $topProducts = DB::table('order_items')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->select(
                'products.id',
                'products.name',
                'products.category',
                'products.stock',
                'products.image',
                DB::raw('SUM(order_items.quantity) as total_sold'),
                DB::raw('SUM(order_items.quantity * order_items.price) as total_revenue')
            )
            ->groupBy('products.id', 'products.name', 'products.category', 'products.stock', 'products.image')
            ->orderByDesc('total_sold')
            ->limit(5)
            ->get();
        
        // Statistik status order
        $orderStats = [
            'pending' => Order::where('status', 'pending')->count(),
            'processing' => Order::where('status', 'processing')->count(),
            'completed' => Order::where('status', 'completed')->count(),
            'cancelled' => Order::where('status', 'cancelled')->count(),
        ];
        
        return view('analytics.index', compact(
            'totalRevenue',
            'totalOrders',
            'totalCustomers',
            'conversionRate',
            'revenueChange',
            'revenueLabels',
            'revenueData',
            'ordersLabels',
            'ordersData',
            'topProducts',
            'orderStats',
            'period'
        ));
    }
    
    public function report(Request $request)
    {
        $type = $request->get('type', 'full');
        $startDate = $request->get('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', Carbon::now()->format('Y-m-d'));
        
        // Filter orders berdasarkan tanggal
        $orders = Order::with(['customer', 'items.product'])
            ->whereBetween('created_at', [$startDate, $endDate])
            ->latest()
            ->get();
        
        $totalRevenue = $orders->where('status', '!=', 'cancelled')->sum('total');
        $totalOrders = $orders->count();
        $completedOrders = $orders->where('status', 'completed')->count();
        $cancelledOrders = $orders->where('status', 'cancelled')->count();
        
        return view('analytics.report', compact(
            'orders',
            'totalRevenue',
            'totalOrders',
            'completedOrders',
            'cancelledOrders',
            'startDate',
            'endDate',
            'type'
        ));
    }
    
    public function downloadReport(Request $request)
    {
        $startDate = $request->get('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', Carbon::now()->format('Y-m-d'));
        
        $orders = Order::with(['customer', 'items.product'])
            ->whereBetween('created_at', [$startDate, $endDate])
            ->latest()
            ->get();
        
        $filename = 'laporan-penjualan-' . $startDate . '-sampai-' . $endDate . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control' => 'no-store, no-cache',
        ];

        $callback = function() use ($orders) {
            $file = fopen('php://output', 'w');

            // Add BOM so Excel reads UTF-8 correctly
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));

            // Detail Orders header (single clean table for Excel)
            fputcsv($file, ['ID', 'Tanggal', 'Customer', 'Email', 'Total', 'Status', 'Pembayaran', 'Item']);

            foreach ($orders as $order) {
                $items = $order->items->map(function($item) {
                    return $item->product->name . ' (x' . $item->quantity . ')';
                })->implode(', ');

                // Ensure values are plain text and do not contain newlines that break columns
                $row = [
                    $order->id,
                    $order->created_at->format('Y-m-d H:i'),
                    strip_tags($order->customer->name ?? 'N/A'),
                    $order->customer->email ?? 'N/A',
                    $order->total,
                    $order->status,
                    $order->payment_method ?? '-',
                    $items
                ];

                fputcsv($file, $row);
            }

            fclose($file);
        };

        return response()->streamDownload($callback, $filename, $headers);
    }
    
    public function allData()
    {
        $orders = Order::with(['customer', 'items.product'])->latest()->get();
        $products = Product::latest()->get();
        $customers = Customer::latest()->get();
        
        return view('analytics.all-data', compact('orders', 'products', 'customers'));
    }
}