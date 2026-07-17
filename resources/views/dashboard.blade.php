@extends('layouts.app')

@section('title', 'Dashboard - Keilora')

@section('content')
<div class="space-y-6">
    <!-- Welcome Header -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Selamat datang kembali, {{ auth()->user()->name }}!</h1>
            <p class="text-sm text-gray-500 mt-1">Berikut ringkasan aktivitas bisnis Anda hari ini.</p>
        </div>
        <a href="{{ route('analytics.report') }}" class="gradient-brand text-white px-4 py-2 rounded-lg font-medium hover:shadow-lg transition flex items-center gap-2 whitespace-nowrap">
            <i class="fas fa-file-export"></i>
            <span>Buat Laporan</span>
        </a>
    </div>

    <!-- Stats Grid (DIPERBAIKI: Rapi & Tidak Keluar Kotak) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total Revenue -->
        <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="flex items-start justify-between mb-4">
                <div class="flex items-center gap-3">
                    <div class="bg-blue-100 p-3 rounded-lg flex-shrink-0">
                        <i class="fas fa-wallet text-blue-600 text-xl"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm text-gray-500 truncate">Total Pendapatan</p>
                    </div>
                </div>
                <span class="text-green-500 text-xs font-medium flex items-center gap-1 flex-shrink-0 bg-green-50 px-2 py-1 rounded-full">
                    <i class="fas fa-arrow-up text-[10px]"></i>
                    <span class="hidden xl:inline">12.5%</span>
                </span>
            </div>
            <h3 class="text-2xl font-bold text-gray-900 break-words">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h3>
        </div>

        <!-- Total Customers -->
        <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="flex items-start justify-between mb-4">
                <div class="flex items-center gap-3">
                    <div class="bg-purple-100 p-3 rounded-lg flex-shrink-0">
                        <i class="fas fa-users text-purple-600 text-xl"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm text-gray-500 truncate">Total Pelanggan</p>
                    </div>
                </div>
                <span class="text-green-500 text-xs font-medium flex items-center gap-1 flex-shrink-0 bg-green-50 px-2 py-1 rounded-full">
                    <i class="fas fa-arrow-up text-[10px]"></i>
                    <span class="hidden xl:inline">8.2%</span>
                </span>
            </div>
            <h3 class="text-2xl font-bold text-gray-900 break-words">{{ $totalCustomers }}</h3>
        </div>

        <!-- Total Orders -->
        <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="flex items-start justify-between mb-4">
                <div class="flex items-center gap-3">
                    <div class="bg-orange-100 p-3 rounded-lg flex-shrink-0">
                        <i class="fas fa-shopping-bag text-orange-600 text-xl"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm text-gray-500 truncate">Total Pesanan</p>
                    </div>
                </div>
                <span class="text-gray-400 text-xs font-medium flex-shrink-0 bg-gray-50 px-2 py-1 rounded-full">
                    <span class="hidden lg:inline">{{ $completedOrders }} selesai</span>
                </span>
            </div>
            <h3 class="text-2xl font-bold text-gray-900 break-words">{{ $totalOrders }}</h3>
        </div>

        <!-- Conversion Rate -->
        <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="flex items-start justify-between mb-4">
                <div class="flex items-center gap-3">
                    <div class="bg-green-100 p-3 rounded-lg flex-shrink-0">
                        <i class="fas fa-chart-line text-green-600 text-xl"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm text-gray-500 truncate">Tingkat Konversi</p>
                    </div>
                </div>
                <span class="text-green-500 text-xs font-medium flex items-center gap-1 flex-shrink-0 bg-green-50 px-2 py-1 rounded-full">
                    <i class="fas fa-arrow-up text-[10px]"></i>
                    <span class="hidden xl:inline">4.7%</span>
                </span>
            </div>
            <h3 class="text-2xl font-bold text-gray-900 break-words">{{ number_format($conversionRate, 1) }}%</h3>
        </div>
    </div>

    <!-- Sales Performance Chart -->
    <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-6">
            <div>
                <h3 class="text-lg font-semibold text-gray-900">Performa Penjualan</h3>
                <p class="text-sm text-gray-500">
                    {{ $chartData['isSample'] ? 'Contoh statistik penjualan untuk periode yang dipilih' : 'Data penjualan berdasarkan periode yang dipilih' }}
                </p>
            </div>
            <select id="periodFilter" class="px-4 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-purple-500 bg-white" onchange="changePeriod(this.value)">
                <option value="daily" {{ $period === 'daily' ? 'selected' : '' }}>Harian</option>
                <option value="weekly" {{ $period === 'weekly' ? 'selected' : '' }}>Mingguan</option>
                <option value="monthly" {{ $period === 'monthly' ? 'selected' : '' }}>Bulanan</option>
            </select>
        </div>
        
        <div class="relative h-80 w-full">
            <canvas id="salesChart"></canvas>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Recent Activity -->
        <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-gray-900">Aktivitas Terbaru</h3>
                <a href="{{ route('orders.index') }}" class="text-purple-600 text-sm font-medium hover:underline whitespace-nowrap">Lihat semua</a>
            </div>
            
            <div class="space-y-4">
                @forelse($recentActivities as $activity)
                <div class="flex items-start gap-3">
                    <div class="bg-{{ $activity['color'] }}-100 p-2 rounded-lg flex-shrink-0">
                        <i class="fas fa-{{ $activity['icon'] }} text-{{ $activity['color'] }}-600 text-sm"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm text-gray-900 break-words">{{ $activity['description'] }}</p>
                        <p class="text-xs text-gray-500 mt-1">{{ $activity['time'] }}</p>
                    </div>
                </div>
                @empty
                <div class="text-center py-8">
                    <div class="bg-gray-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-bell text-gray-400 text-2xl"></i>
                    </div>
                    <p class="text-sm text-gray-500">Belum ada aktivitas</p>
                </div>
                @endforelse
            </div>
        </div>

        <!-- Recent Orders -->
        <div class="lg:col-span-2 bg-white p-6 rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-6">
                <div>
                    <h3 class="text-lg font-semibold text-gray-900">Pesanan Terbaru</h3>
                    <p class="text-sm text-gray-500">Daftar transaksi terbaru</p>
                </div>
                <button onclick="exportCSV()" class="gradient-brand text-white px-4 py-2 rounded-lg text-sm font-medium hover:shadow-lg transition flex items-center gap-2 whitespace-nowrap">
                    <i class="fas fa-download"></i>
                    <span>Ekspor CSV</span>
                </button>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[600px]">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase whitespace-nowrap">ID Pesanan</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase whitespace-nowrap">Pelanggan</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase whitespace-nowrap">Produk</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase whitespace-nowrap">Total</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase whitespace-nowrap">Status</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase whitespace-nowrap">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($recentOrders as $order)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-4 py-3 text-sm font-medium text-gray-900 whitespace-nowrap">#{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}</td>
                            <td class="px-4 py-3 text-sm text-gray-900 truncate max-w-[150px]" title="{{ $order->customer->name ?? 'Umum' }}">{{ $order->customer->name ?? 'Umum' }}</td>
                            
                            <td class="px-4 py-3 text-sm text-gray-600">
                                @if($order->items->isNotEmpty())
                                    <span class="block truncate max-w-[150px]" title="{{ $order->items->first()->product->name ?? 'Produk' }}">
                                        {{ $order->items->first()->product->name ?? 'Produk' }} ({{ $order->items->first()->quantity }}x)
                                    </span>
                                    @if($order->items->count() > 1)
                                        <span class="text-xs text-gray-400">+{{ $order->items->count() - 1 }} lainnya</span>
                                    @endif
                                @else
                                    -
                                @endif
                            </td>
                            
                            <td class="px-4 py-3 text-sm font-semibold text-gray-900 whitespace-nowrap">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                            
                            <td class="px-4 py-3 whitespace-nowrap">
                                <span class="px-3 py-1 rounded-full text-xs font-medium border {{ $order->status_color }}">
                                    {{ $order->status_label }}
                                </span>
                            </td>
                            
                            <td class="px-4 py-3 text-sm text-gray-500 whitespace-nowrap">{{ $order->created_at->format('d M Y') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-4 py-12 text-center">
                                <div class="flex flex-col items-center">
                                    <div class="bg-gray-100 w-16 h-16 rounded-full flex items-center justify-center mb-3">
                                        <i class="fas fa-shopping-bag text-gray-400 text-2xl"></i>
                                    </div>
                                    <p class="text-sm text-gray-500 mb-3">Belum ada pesanan</p>
                                    <a href="{{ route('orders.create') }}" class="gradient-brand text-white px-4 py-2 rounded-lg text-sm font-medium hover:shadow-lg transition">
                                        + Buat Pesanan Pertama
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Initialize Chart
const ctx = document.getElementById('salesChart').getContext('2d');
const chartData = @json($chartData);
const rupiah = new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    maximumFractionDigits: 0
});

let salesChart = new Chart(ctx, {
    type: 'line',
    data: {
        labels: chartData.labels,
        datasets: [{
            label: 'Penjualan',
            data: chartData.data,
            borderColor: '#8b5cf6',
            backgroundColor: 'rgba(139, 92, 246, 0.1)',
            borderWidth: 3,
            tension: 0.4,
            fill: true,
            pointBackgroundColor: '#8b5cf6',
            pointBorderColor: '#fff',
            pointBorderWidth: 2,
            pointRadius: 4,
            pointHoverRadius: 6
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: false
            },
            tooltip: {
                mode: 'index',
                intersect: false,
                backgroundColor: 'rgba(255, 255, 255, 0.9)',
                titleColor: '#1f2937',
                bodyColor: '#6b7280',
                borderColor: '#e5e7eb',
                borderWidth: 1,
                padding: 12,
                displayColors: false,
                callbacks: {
                    label: function(context) {
                        return rupiah.format(context.parsed.y);
                    }
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                grid: {
                    color: '#f3f4f6',
                    drawBorder: false
                },
                ticks: {
                    callback: function(value) {
                        return rupiah.format(value);
                    },
                    color: '#6b7280'
                }
            },
            x: {
                grid: {
                    display: false,
                    drawBorder: false
                },
                ticks: {
                    color: '#6b7280'
                }
            }
        },
        interaction: {
            mode: 'nearest',
            axis: 'x',
            intersect: false
        }
    }
});

// Change Period Filter
function changePeriod(period) {
    window.location.href = '{{ route('dashboard') }}?period=' + period;
}

// Export CSV Function
function exportCSV() {
    const url = '{{ route('export.orders') }}';
    // Open in new tab to trigger download without navigating away
    window.open(url, '_blank');
}
</script>
@endpush
@endsection
