<?php

namespace App\Http\Controllers;

use App\Models\LogHistory;

class LogHistoryReportController extends Controller
{
    public function index()
    {
        $logs = LogHistory::latest()->paginate(20);
        return view('reports.log-histories', compact('logs'));
    }
}