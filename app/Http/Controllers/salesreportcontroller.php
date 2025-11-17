<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;

class SalesReportController extends Controller
{
    public function index()
    {
        $sales = Order::with('customer', 'cash')->latest()->get();
        return view('reports.sales', compact('sales'));
    }

    public function printPdf()
    {
        $sales = Order::with('customer', 'cash')->latest()->get();
        $pdf = Pdf::loadView('reports.sales-pdf', compact('sales'));
        return $pdf->download('Laporan-Penjualan-' . now()->format('d-m-Y') . '.pdf');
    }
}