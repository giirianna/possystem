<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category', 'unit')->get();
        return view('products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();
        $units = Unit::all();
        return view('products.create', compact('categories', 'units'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'product_code' => 'required|string|max:50|unique:products,product_code',
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'base_unit_id' => 'required|exists:units,id',
            'base_stock' => 'required|integer|min:0',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        Product::create([
            'product_code' => $request->product_code,
            'barcode' => $request->barcode,
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'category_id' => $request->category_id,
            'description' => $request->description,
            'image' => $request->image,
            'status_active' => $request->has('status_active'),
            'status_discount' => $request->has('status_discount'),
            'status_display' => $request->has('status_display'),
            'note' => $request->note,
            'position' => $request->position ?? 0,
            'reminder' => $request->reminder,
            'link' => $request->link,
            'expire_date' => $request->expire_date,
            'sold' => 0,
            'base_unit_id' => $request->base_unit_id,
            'base_stock' => $request->base_stock,
        ]);

        return redirect()->route('products.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        $units = Unit::all();
        return view('products.edit', compact('product', 'categories', 'units'));
    }

    public function update(Request $request, Product $product)
    {
        $validator = Validator::make($request->all(), [
            'product_code' => 'required|string|max:50|unique:products,product_code,' . $product->id,
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'base_unit_id' => 'required|exists:units,id',
            'base_stock' => 'required|integer|min:0',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $product->update([
            'product_code' => $request->product_code,
            'barcode' => $request->barcode,
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'category_id' => $request->category_id,
            'description' => $request->description,
            'image' => $request->image,
            'status_active' => $request->has('status_active'),
            'status_discount' => $request->has('status_discount'),
            'status_display' => $request->has('status_display'),
            'note' => $request->note,
            'position' => $request->position ?? 0,
            'reminder' => $request->reminder,
            'link' => $request->link,
            'expire_date' => $request->expire_date,
            'sold' => $request->sold ?? $product->sold,
            'base_unit_id' => $request->base_unit_id,
            'base_stock' => $request->base_stock,
        ]);

        return redirect()->route('products.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('products.index')->with('success', 'Produk berhasil dihapus.');
    }
}