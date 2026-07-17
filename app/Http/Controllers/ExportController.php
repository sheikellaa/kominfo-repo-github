<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Order;
use Illuminate\Support\Facades\Response;

class ExportController extends Controller
{
    public function orders()
    {
        $orders = Order::with('customer')->get();
        
        $filename = 'pesanan_' . date('Y-m-d') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control' => 'no-store, no-cache',
        ];

        $callback = function() use ($orders) {
            $file = fopen('php://output', 'w');

            // Add BOM for UTF-8 so Excel reads encoding correctly
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));

            fputcsv($file, ['ID Pesanan', 'Pelanggan', 'Email', 'Produk', 'Total', 'Status', 'Tanggal']);

            foreach ($orders as $order) {
                fputcsv($file, [
                    $order->id,
                    $order->customer->name ?? ($order->customer_name ?? 'N/A'),
                    $order->customer->email ?? ($order->customer_email ?? 'N/A'),
                    $order->product_name ?? 'N/A',
                    $order->total,
                    $order->status,
                    $order->created_at->format('Y-m-d H:i')
                ]);
            }

            fclose($file);
        };

        return response()->streamDownload($callback, $filename, $headers);
    }
    
    public function customers()
    {
        $customers = User::where('role', 'customer')->get();
        
        $filename = 'pelanggan_' . date('Y-m-d') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control' => 'no-store, no-cache',
        ];

        $callback = function() use ($customers) {
            $file = fopen('php://output', 'w');

            // Add BOM for UTF-8 so Excel reads encoding correctly
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));

            fputcsv($file, ['ID', 'Nama', 'Email', 'Telepon', 'Alamat', 'Terdaftar']);

            foreach ($customers as $customer) {
                fputcsv($file, [
                    $customer->id,
                    $customer->name,
                    $customer->email,
                    $customer->phone ?? '-',
                    $customer->address ?? '-',
                    $customer->created_at->format('Y-m-d H:i')
                ]);
            }

            fclose($file);
        };

        return response()->streamDownload($callback, $filename, $headers);
    }
}