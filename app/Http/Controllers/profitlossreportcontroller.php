<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Purchase;
use Illuminate\Support\Facades\DB;

class ProfitLossReportController extends Controller
{
    public function index()
    {
        // Ambil semua penjualan & pembelian
        $sales = Order::where('status', 'completed')->get();
        $purchases = Purchase::where('status', 'completed')->get();

        // Hitung total
        $totalSales = $sales->sum('total_cost');
        $totalPurchases = $purchases->sum('total_cost');
        $profit = $totalSales - $totalPurchases;

        return view('reports.profit-loss', compact(
            'sales',
            'purchases',
            'totalSales',
            'totalPurchases',
            'profit'
        ));
    }
}