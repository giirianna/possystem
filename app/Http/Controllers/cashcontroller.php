<?php

namespace App\Http\Controllers;

use App\Models\Cash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CashController extends Controller
{
    public function index()
    {
        $cashes = Cash::all();
        return view('cashes.index', compact('cashes'));
    }

    public function create()
    {
        return view('cashes.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:100',
            'amount' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        Cash::create([
            'name' => $request->name,
            'amount' => $request->amount,
        ]);

        return redirect()->route('cashes.index')->with('success', 'Kas berhasil ditambahkan.');
    }

    public function edit(Cash $cash)
    {
        return view('cashes.edit', compact('cash'));
    }

    public function update(Request $request, Cash $cash)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:100',
            'amount' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $cash->update([
            'name' => $request->name,
            'amount' => $request->amount,
        ]);

        return redirect()->route('cashes.index')->with('success', 'Kas berhasil diperbarui.');
    }

    public function destroy(Cash $cash)
    {
        $cash->delete();
        return redirect()->route('cashes.index')->with('success', 'Kas berhasil dihapus.');
    }
}