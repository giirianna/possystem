<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use Barryvdh\DomPDF\Facade\Pdf;

class PurchaseReportController extends Controller
{
    public function index()
    {
        $purchases = Purchase::with('supplier', 'cash')->latest()->get();
        return view('reports.purchases', compact('purchases'));
    }

    public function printPdf()
    {
        $purchases = Purchase::with('supplier', 'cash')->latest()->get();
        $pdf = Pdf::loadView('reports.purchases-pdf', compact('purchases'));
        return $pdf->download('Laporan-Pembelian-' . now()->format('d-m-Y') . '.pdf');
    }
}