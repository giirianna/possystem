<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\TransactionCategory;
use App\Models\Cash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::with('category', 'cash')->latest()->get();
        return view('transactions.index', compact('transactions'));
    }

    public function create()
    {
        $categories = TransactionCategory::all();
        $cashes = Cash::all();
        return view('transactions.create', compact('categories', 'cashes'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'date' => 'required|date',
            'transaction_category_id' => 'required|exists:transaction_categories,id',
            'cash_id' => 'required|exists:cashes,id',
            'name' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        Transaction::create($request->only([
            'date', 'transaction_category_id', 'cash_id', 'name', 'amount', 'description'
        ]));

        return redirect()->route('transactions.index')->with('success', 'Transaksi keuangan berhasil ditambahkan.');
    }

    public function edit(Transaction $transaction)
    {
        $categories = TransactionCategory::all();
        $cashes = Cash::all();
        return view('transactions.edit', compact('transaction', 'categories', 'cashes'));
    }

    public function update(Request $request, Transaction $transaction)
    {
        $validator = Validator::make($request->all(), [
            'date' => 'required|date',
            'transaction_category_id' => 'required|exists:transaction_categories,id',
            'cash_id' => 'required|exists:cashes,id',
            'name' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $transaction->update($request->only([
            'date', 'transaction_category_id', 'cash_id', 'name', 'amount', 'description'
        ]));

        return redirect()->route('transactions.index')->with('success', 'Transaksi keuangan berhasil diperbarui.');
    }

    public function destroy(Transaction $transaction)
    {
        $transaction->delete();
        return redirect()->route('transactions.index')->with('success', 'Transaksi keuangan berhasil dihapus.');
    }
}