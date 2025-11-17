<?php

namespace App\Http\Controllers\Report;

use App\Http\Controllers\Controller;
use App\Models\LogHistory;
use PDF;

class LogHistoryReportController extends Controller
{
    public function index()
    {
        $logs = LogHistory::latest()->get();
        return view('reports.log-histories.index', compact('logs'));
    }

    public function printPdf()
    {
        $logs = LogHistory::latest()->get();
        $pdf = PDF::loadView('reports.log-histories.pdf', compact('logs'));
        return $pdf->download('Log-Histories-' . now()->format('d-m-Y') . '.pdf');
    }
}