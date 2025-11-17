<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Customer;
use App\Models\Cash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SaleController extends Controller
{
    public function index()
    {
        $sales = Sale::with('customer', 'cash')->get();
        return view('sales.index', compact('sales'));
    }

    public function create()
    {
        $customers = Customer::all();
        $cashes = Cash::all();
        return view('sales.create', compact('customers', 'cashes'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'sale_number' => 'required|string|max:50|unique:sales,sale_number',
            'customer_id' => 'nullable|exists:customers,id',
            'cash_id' => 'required|exists:cashes,id',
            'sale_date' => 'required|date',
            'total_cost' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        Sale::create([
            'sale_number' => $request->sale_number,
            'customer_id' => $request->customer_id,
            'cash_id' => $request->cash_id,
            'sale_date' => $request->sale_date,
            'total_cost' => $request->total_cost,
        ]);

        return redirect()->route('sales.index')->with('success', 'Penjualan berhasil dibuat.');
    }

    public function show(Sale $sale)
    {
        $sale->load('customer', 'cash', 'items.product.category');
        return view('sales.show', compact('sale'));
    }

    public function edit(Sale $sale)
    {
        $customers = Customer::all();
        $cashes = Cash::all();
        return view('sales.edit', compact('sale', 'customers', 'cashes'));
    }

    public function update(Request $request, Sale $sale)
    {
        $validator = Validator::make($request->all(), [
            'sale_number' => 'required|string|max:50|unique:sales,sale_number,' . $sale->id,
            'customer_id' => 'nullable|exists:customers,id',
            'cash_id' => 'required|exists:cashes,id',
            'sale_date' => 'required|date',
            'total_cost' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $sale->update([
            'sale_number' => $request->sale_number,
            'customer_id' => $request->customer_id,
            'cash_id' => $request->cash_id,
            'sale_date' => $request->sale_date,
            'total_cost' => $request->total_cost,
        ]);

        return redirect()->route('sales.index')->with('success', 'Penjualan berhasil diperbarui.');
    }

    public function destroy(Sale $sale)
    {
        $sale->delete();
        return redirect()->route('sales.index')->with('success', 'Penjualan berhasil dihapus.');
    }
    
}