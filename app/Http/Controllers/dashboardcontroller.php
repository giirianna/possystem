<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\{Order, Purchase, Cash, Product, Customer};

class DashboardController extends Controller
{
    // Contoh di DashboardController.php
public function index()
{
    // Contoh menghitung statistik
    $todaySales = Order::whereDate('created_at', today())->sum('total_price'); // Ganti dengan model dan logika kamu
    $totalProducts = Product::count(); // Ganti dengan model kamu
    $totalCustomers = Customer::count(); // Ganti dengan model kamu
    $lowStockProducts = Product::where('stock', '<', 10)->count(); // Ganti dengan logika dan model kamu

    $stats = [
        'today_sales' => $todaySales,
        'total_products' => $totalProducts,
        'total_customers' => $totalCustomers,
        'low_stock_count' => $lowStockProducts,
    ];

    // Contoh data grafik
    $salesData = [
        'labels' => ['1', '5', '10', '15', '20', '25', '30'],
        'data' => [1200000, 1900000, 1500000, 2100000, 1800000, 2300000, 2450000], // Ganti dengan data dinamis dari DB
    ];

    // Contoh aktivitas terbaru
    $activities = [
        // Ambil data dari berbagai model, urutkan berdasarkan created_at
        // Misalnya dari Order, Purchase, StockAdjustment, dsb.
        // Contoh struktur:
        ['title' => 'Penjualan #INV-00123', 'description' => 'Oleh: Budi Santoso', 'time' => '10 menit lalu', 'type' => 'sale'],
        ['title' => 'Pembelian #PO-00045', 'description' => 'Dari: CV Maju Jaya', 'time' => '2 jam lalu', 'type' => 'purchase'],
        ['title' => 'Penyesuaian Stok', 'description' => 'Produk: Buku Tulis A5', 'time' => '1 hari lalu', 'type' => 'adjustment'],
    ];

    $storeInfo = [
        'name' => 'CV. Cahaya Abadi',
        'address' => 'Jl. Merdeka No. 123, Kota Bandung',
        'phone' => '(022) 12345678',
        'email' => 'info@cahayaabadi.com',
    ];

    $data = [
        'stats' => $stats,
        'salesData' => $salesData,
        'activities' => $activities,
        'storeInfo' => $storeInfo,
    ];

    return view('dashboard.index', $data); // Pastikan view path nya benar
}
}
