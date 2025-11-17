<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\{Order, Product, Customer, Purchase};

class WelcomeController extends Controller
{
    public function index()
    {
        // Stats KPI (dari DB)
        $totalSales = Order::sum('total_amount') ?? 0;
        $totalProfit = $totalSales - (Purchase::sum('total_cost') ?? 0);
        $totalCost = Purchase::sum('total_cost') ?? 0;
        $revenue = $totalSales;
        $netIncome = $totalProfit * 0.3; // Contoh 30% net
        $todaySales = Order::whereDate('order_date', now())->sum('total_amount') ?? 0;
        $members = Customer::count() ?? 0;

        // Gross Sales untuk Main Chart (last 30 days)
        $salesOverview = Order::select(DB::raw('DATE(order_date) as date'), DB::raw('SUM(total_amount) as total'))
                              ->where('order_date', '>=', now()->subDays(30))
                              ->groupBy('date')
                              ->orderBy('date')
                              ->pluck('total', 'date')
                              ->toArray();
        $salesLabels = collect(range(0, 29))->map(fn($i) => now()->subDays($i)->format('M d'))->reverse()->values()->toArray();
        $salesData = array_map(fn($label) => $salesOverview[now()->subDays(collect($salesLabels)->search($label))->format('Y-m-d')] ?? 0, $salesLabels);

        // Earnings Chart (Fashion vs Accessories - asumsi category di Product)
        $earningsFashion = Product::where('category', 'fashion')->sum('price') ?? 0;
        $earningsAccessories = Product::where('category', 'accessories')->sum('price') ?? 0;

        // Conversions Chart (last 7 days orders count)
        $activityData = Order::select(DB::raw('DATE(order_date) as date'), DB::raw('COUNT(*) as count'))
                             ->where('order_date', '>=', now()->subDays(7))
                             ->groupBy('date')
                             ->orderBy('date')
                             ->pluck('count', 'date')
                             ->toArray();
        $activityLabels = collect(range(0, 6))->map(fn($i) => now()->subDays($i)->format('M d'))->reverse()->values()->toArray();
        $activityChartData = array_map(fn($label) => $activityData[now()->subDays(collect($activityLabels)->search($label))->format('Y-m-d')] ?? 0, $activityLabels);

        // Enterprise Clients Table (recent customers with orders count)
        $enterpriseClients = Customer::withCount('orders')->latest()->take(5)->get();

        return view('welcome', compact(
            'totalSales', 'totalProfit', 'totalCost', 'revenue', 'netIncome', 'todaySales', 'members',
            'salesLabels', 'salesData', 'earningsFashion', 'earningsAccessories',
            'activityLabels', 'activityChartData', 'enterpriseClients'
        ));
    }
}
