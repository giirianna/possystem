<?php

namespace App\Http\Controllers;

use App\Models\StockOpname;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class StockOpnameController extends Controller
{
    public function index()
    {
        $opnames = StockOpname::with('details.product')->latest()->get();
        return view('stock-opname.index', compact('opnames'));
    }

    public function create()
    {
        $products = Product::all();
        return view('stock-opname.create', compact('products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'opname_date' => 'required|date',
            'description' => 'nullable|string',
            'products'    => 'required|array',
            'products.*.product_id' => 'exists:products,id',
            'products.*.physical_stock' => 'required|integer|min:0',
        ]);

        $opname = StockOpname::create([
            'opname_number' => 'OPN' . now()->format('ymd') . strtoupper(Str::random(4)),
            'opname_date'   => $request->opname_date,
            'description'   => $request->description,
        ]);

        foreach ($request->products as $item) {
            $product = Product::findOrFail($item['product_id']);
            $systemStock = $product->base_stock;
            $physicalStock = $item['physical_stock'];
            $difference = $physicalStock - $systemStock;

            $opname->details()->create([
                'product_id'      => $product->id,
                'system_stock'    => $systemStock,
                'physical_stock'  => $physicalStock,
                'difference'      => $difference,
                'description_detail' => $item['description_detail'] ?? null,
            ]);
        }

        return redirect()->route('stock-opname.index')->with('success', 'Stock Opname berhasil dibuat.');
    }

    public function show(StockOpname $stockOpname)
    {
        $stockOpname->load('details.product');
        return view('stock-opname.show', compact('stockOpname'));
    }

    public function edit(StockOpname $stockOpname)
    {
        $products = Product::all();
        $stockOpname->load('details');
        return view('stock-opname.edit', compact('stockOpname', 'products'));
    }

    public function update(Request $request, StockOpname $stockOpname)
    {
        // Untuk kesederhanaan, update hanya deskripsi & tanggal (detail tidak diupdate di edit)
        // Atau kamu bisa izinkan full edit dengan hapus detail lama → buat baru
        $request->validate([
            'opname_date' => 'required|date',
            'description' => 'nullable|string',
        ]);

        $stockOpname->update([
            'opname_date' => $request->opname_date,
            'description' => $request->description,
        ]);

        return redirect()->route('stock-opname.index')->with('success', 'Stock Opname berhasil diperbarui.');
    }

    public function destroy(StockOpname $stockOpname)
    {
        $stockOpname->delete();
        return redirect()->route('stock-opname.index')->with('success', 'Stock Opname berhasil dihapus.');
    }
}