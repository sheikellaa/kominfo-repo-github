<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\User;
use App\Models\Product;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $period = $request->input('period', 'weekly');
        $period = in_array($period, ['daily', 'weekly', 'monthly'], true) ? $period : 'weekly';
        
        // Calculate date range based on period
        $dateRange = $this->getDateRange($period);
        
        // Statistics
        $totalRevenue = Order::where('status', '!=', 'dibatalkan')
            ->whereBetween('created_at', $dateRange)
            ->sum('total');
            
        $totalCustomers = User::where('role', 'customer')->count();
        $totalOrders = Order::whereBetween('created_at', $dateRange)->count();
        
        // Perbaikan: Gunakan status 'selesai' sesuai model kamu
        $completedOrders = Order::where('status', 'selesai')
            ->whereBetween('created_at', $dateRange)
            ->count();
        
        // Conversion rate
        $conversionRate = $totalOrders > 0 ? ($completedOrders / $totalOrders) * 100 : 0;
        
        // Sales Performance Data for Chart
        $chartData = $this->getSalesChartData($period, $dateRange);
        
        // PERBAIKAN 1: Ganti 'products' dengan 'items.product' sesuai relasi model Order kamu
        $recentOrders = Order::with(['customer', 'items.product'])
            ->latest()
            ->take(10)
            ->get();
        
        // Recent Activities
        $recentActivities = $this->getRecentActivities();
        
        return view('dashboard', compact(
            'totalRevenue',
            'totalCustomers',
            'totalOrders',
            'completedOrders',
            'conversionRate',
            'chartData',
            'recentOrders',
            'recentActivities',
            'period'
        ));
    }
    
    private function getDateRange($period)
    {
        $now = Carbon::now();
        
        switch ($period) {
            case 'daily':
                return [$now->copy()->startOfDay(), $now->copy()->endOfDay()];
            case 'monthly':
                return [$now->copy()->startOfMonth(), $now->copy()->endOfMonth()];
            default: // weekly
                return [$now->copy()->startOfWeek(), $now->copy()->endOfWeek()];
        }
    }
    
    private function getSalesChartData($period, $dateRange)
    {
        $data = [];
        $labels = [];

        // Ambil seluruh transaksi pada periode sekali saja. Nilai grafik tetap
        // dalam Rupiah agar angka pada tooltip selalu akurat.
        $salesByDate = Order::query()
            ->where('status', '!=', 'dibatalkan')
            ->whereBetween('created_at', $dateRange)
            ->get(['created_at', 'total'])
            ->groupBy(fn (Order $order) => $order->created_at->format(
                $period === 'daily' ? 'Y-m-d-H' : 'Y-m-d'
            ))
            ->map(fn ($orders) => (float) $orders->sum('total'));
        
        if ($period === 'daily') {
            // Data per jam untuk hari ini
            for ($i = 0; $i < 24; $i++) {
                $labels[] = sprintf('%02d:00', $i);
                $hour = Carbon::parse($dateRange[0])->addHours($i);
                $data[] = $salesByDate->get($hour->format('Y-m-d-H'), 0);
            }
        } elseif ($period === 'weekly') {
            // Data per hari untuk minggu ini
            $days = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
            for ($i = 0; $i < 7; $i++) {
                $date = Carbon::parse($dateRange[0])->addDays($i);
                $labels[] = $days[$date->dayOfWeek];
                
                $data[] = $salesByDate->get($date->format('Y-m-d'), 0);
            }
        } else {
            // PERBAIKAN: Data per hari untuk bulan ini (SETIAP HARI, bukan setiap 3 hari)
            $daysInMonth = Carbon::parse($dateRange[1])->day;
            for ($i = 1; $i <= $daysInMonth; $i++) { // UBAH DARI $i += 3 MENJADI $i++
                $labels[] = "Tgl {$i}";
                $date = Carbon::parse($dateRange[0])->day($i);
                
                $data[] = $salesByDate->get($date->format('Y-m-d'), 0);
            }
        }
        
        $hasData = collect($data)->contains(fn ($value) => $value > 0);

        return [
            'labels' => $labels,
            'data' => $hasData ? $data : $this->getPreviewSalesData($period, count($labels)),
            'isSample' => ! $hasData,
        ];
    }

    /**
     * Data tampilan agar grafik tetap informatif sebelum ada transaksi pada
     * periode terpilih. Data asli akan selalu menggantikannya saat tersedia.
     */
    private function getPreviewSalesData(string $period, int $labelCount): array
    {
        $samples = [
            'daily' => [0, 0, 0, 0, 0, 0, 0, 0, 1250000, 2800000, 4650000, 3200000, 6100000, 8450000, 12500000, 9800000, 14300000, 7200000, 5200000, 3300000, 1800000, 950000, 0, 0],
            'weekly' => [8500000, 12300000, 9800000, 15600000, 11250000, 18750000, 9400000],
            'monthly' => [8200000, 6500000, 9100000, 12400000, 7800000, 10500000, 14500000, 11200000, 9200000, 16700000, 13400000, 11800000, 15200000, 9700000, 56000000, 12800000, 8300000, 10500000, 9200000, 14100000, 11900000, 8600000, 13500000, 10100000, 15400000, 11700000, 9600000, 12900000, 8900000, 11000000, 14000000],
        ];

        return array_slice($samples[$period], 0, $labelCount);
    }
    
    private function getRecentActivities()
    {
        $activities = [];
        
        // Get recent orders as activities
        $orders = Order::with('customer')->latest()->take(5)->get();
        
        foreach ($orders as $order) {
            $activities[] = [
                'type' => 'order',
                'description' => "Pesanan baru dari " . ($order->customer->name ?? 'Pelanggan'),
                'time' => $order->created_at->diffForHumans(),
                'icon' => 'shopping-bag',
                'color' => 'purple',
            ];
        }
        
        return $activities;
    }
}
