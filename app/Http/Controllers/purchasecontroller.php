<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use App\Models\Supplier;
use App\Models\Cash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PurchaseController extends Controller
{
    public function index()
    {
        $purchases = Purchase::with('supplier', 'cash')->get();
        return view('purchases.index', compact('purchases'));
    }

    public function create()
    {
        $suppliers = Supplier::all();
        $cashes = Cash::all();
        return view('purchases.create', compact('suppliers', 'cashes'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'purchase_number' => 'required|string|max:50|unique:purchases,purchase_number',
            'purchase_date' => 'required|date',
            'supplier_id' => 'required|exists:suppliers,id',
            'cash_id' => 'required|exists:cashes,id',
            'total_cost' => 'required|numeric|min:0',
            'status' => 'required|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        Purchase::create([
            'purchase_number' => $request->purchase_number,
            'purchase_date' => $request->purchase_date,
            'supplier_id' => $request->supplier_id,
            'cash_id' => $request->cash_id,
            'total_cost' => $request->total_cost,
            'status' => $request->status,
            'description' => $request->description,
            'type_payment' => $request->type_payment,
        ]);

        return redirect()->route('purchases.index')->with('success', 'Pembelian berhasil ditambahkan.');
    }

    public function edit(Purchase $purchase)
    {
        $suppliers = Supplier::all();
        $cashes = Cash::all();
        return view('purchases.edit', compact('purchase', 'suppliers', 'cashes'));
    }

    public function update(Request $request, Purchase $purchase)
    {
        $validator = Validator::make($request->all(), [
            'purchase_number' => 'required|string|max:50|unique:purchases,purchase_number,' . $purchase->id,
            'purchase_date' => 'required|date',
            'supplier_id' => 'required|exists:suppliers,id',
            'cash_id' => 'required|exists:cashes,id',
            'total_cost' => 'required|numeric|min:0',
            'status' => 'required|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $purchase->update([
            'purchase_number' => $request->purchase_number,
            'purchase_date' => $request->purchase_date,
            'supplier_id' => $request->supplier_id,
            'cash_id' => $request->cash_id,
            'total_cost' => $request->total_cost,
            'status' => $request->status,
            'description' => $request->description,
            'type_payment' => $request->type_payment,
        ]);

        return redirect()->route('purchases.index')->with('success', 'Pembelian berhasil diperbarui.');
    }

    public function destroy(Purchase $purchase)
    {
        $purchase->delete();
        return redirect()->route('purchases.index')->with('success', 'Pembelian berhasil dihapus.');
    }
}