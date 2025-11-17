<?php

namespace App\Http\Controllers;

use App\Models\Adjustment;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdjustmentController extends Controller
{
    public function index()
    {
        $adjustments = Adjustment::with('details.product')->latest()->get();
        return view('adjustment.index', compact('adjustments'));
    }

    public function create()
    {
        $products = Product::all();
        return view('adjustment.create', compact('products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'adjustment_date' => 'required|date',
            'description'     => 'nullable|string',
            'products'        => 'required|array',
            'products.*.product_id' => 'exists:products,id',
            'products.*.quantity'   => 'required|integer',
            'products.*.reason'     => 'required|string|max:255',
        ]);

        $adjustment = Adjustment::create([
            'adjustment_number' => 'ADJ' . now()->format('ymd') . strtoupper(Str::random(4)),
            'adjustment_date'   => $request->adjustment_date,
            'description'       => $request->description,
            'total'             => 0, // bisa dihitung jika ada nilai moneter
        ]);

        foreach ($request->products as $item) {
            $product = Product::findOrFail($item['product_id']);
            $adjustment->details()->create([
                'product_id'   => $product->id,
                'name'         => $product->name,
                'product_code' => $product->product_code,
                'quantity'     => $item['quantity'],
                'reason'       => $item['reason'],
            ]);
        }

        return redirect()->route('adjustment.index')->with('success', 'Penyesuaian stok berhasil dibuat.');
    }

    public function show(Adjustment $adjustment)
    {
        $adjustment->load('details.product');
        return view('adjustment.show', compact('adjustment'));
    }

    public function edit(Adjustment $adjustment)
    {
        // Opsional: jika butuh edit, tapi biasanya adjustment tidak diedit
        return redirect()->route('adjustment.index');
    }

    public function update(Request $request, Adjustment $adjustment)
    {
        // Tidak diimplementasi untuk tugas PKL (opsional)
    }

    public function destroy(Adjustment $adjustment)
    {
        $adjustment->delete();
        return redirect()->route('adjustment.index')->with('success', 'Penyesuaian stok berhasil dihapus.');
    }
}