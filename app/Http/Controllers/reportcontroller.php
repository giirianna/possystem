<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\{Order, Purchase, ProfitLoss, Product};
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function sales(Request $request)
    {
        $from = $request->from ?? now()->subDays(30)->toDateString();
        $to = $request->to ?? now()->toDateString();
        $sales = Order::with('customer', 'items')
            ->whereBetween('order_date', [$from, $to])
            ->where('status', 'completed')
            ->get();
        $totalSales = $sales->sum('total_cost');
        return view('reports.sales', compact('sales', 'totalSales', 'from', 'to'));
    }

    public function purchases(Request $request)
    {
        $from = $request->from ?? now()->subDays(30)->toDateString();
        $to = $request->to ?? now()->toDateString();
        $purchases = Purchase::with('supplier', 'items')
            ->whereBetween('purchase_date', [$from, $to])
            ->get();
        $totalPurchases = $purchases->sum('total_cost');
        return view('reports.purchases', compact('purchases', 'totalPurchases', 'from', 'to'));
    }

    public function profitLoss(Request $request)
    {
        $from = $request->from ?? now()->subDays(30)->toDateString();
        $to = $request->to ?? now()->toDateString();
        $sales = Order::whereBetween('order_date', [$from, $to])->sum('total_cost');
        $purchases = Purchase::whereBetween('purchase_date', [$from, $to])->sum('total_cost');
        $profit = $sales - $purchases;
        // Simpan ke ProfitLoss jika perlu
        ProfitLoss::create(['date' => now(), 'category' => 'Profit', 'amount' => $profit]);
        return view('reports.profit-loss', compact('sales', 'purchases', 'profit', 'from', 'to'));
    }

    public function stock(Request $request)
    {
        $products = Product::with('category')->get();  // Tampilkan semua stock
        return view('reports.stock', compact('products'));
    }
}
