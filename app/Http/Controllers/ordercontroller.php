<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\{Order, OrderItem, Product, Customer, Cash};
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('customer', 'items.product')->paginate(10);
        return view('orders.index', compact('orders'));
    }

    public function pos()  // Halaman POS
    {
        $products = Product::where('status_active', 1)->with('category')->get();  // Untuk search AJAX
        $customers = Customer::all();
        $cash = Cash::first();  // Default cash
        session(['cart' => []]);  // Reset cart
        return view('sales.pos', compact('products', 'customers', 'cash'));
    }

    public function addItem(Request $request)  // AJAX: Tambah item ke cart
    {
        $product = Product::findOrFail($request->product_id);
        $quantity = $request->quantity ?? 1;
        $price = $product->units->where('is_base', 1)->first()->price_before_discount ?? 0;

        $cart = session('cart', []);
        $cart[] = [
            'product_id' => $product->id,
            'name' => $product->name,
            'quantity' => $quantity,
            'price' => $price,
            'total' => $quantity * $price,
        ];

        session(['cart' => $cart]);
        return response()->json(['success' => true, 'cart' => $cart, 'subtotal' => array_sum(array_column($cart, 'total'))]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'nullable|exists:customers,id',
            'input_payment' => 'required|numeric|min:0',
            // ... validasi lain
        ]);

        $cart = session('cart', []);
        if (empty($cart)) {
            return back()->with('error', 'Cart is empty.');
        }

        DB::beginTransaction();
        try {
            $order = Order::create(array_merge($validated, [
                'order_date' => now(),
                'order_number' => 'ORD' . time(),
                'cash_id' => $request->cash_id ?? 1,
                'total_cost_before' => array_sum(array_column($cart, 'total')),
                'total_cost' => array_sum(array_column($cart, 'total')),  // Hitung discount jika ada
                'status' => 'completed',
                'type_payment' => $request->type_payment ?? 'cash',
            ]));

            foreach ($cart as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'order_price' => $item['price'],
                    'total_price' => $item['total'],
                ]);

                // Update stock
                $product = Product::find($item['product_id']);
                $product->decrement('base_stock', $item['quantity']);
            }

            session(['cart' => []]);
            DB::commit();
            return redirect()->route('orders.index')->with('success', 'Order completed.');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Order failed: ' . $e->getMessage());
        }
    }

    

    // Method lain: edit, update, destroy (pola sama seperti ProductController)
}
