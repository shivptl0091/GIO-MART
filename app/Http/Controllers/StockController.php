<?php

namespace App\Http\Controllers;

use App\Models\Stock;
use App\Models\Product;
use Illuminate\Http\Request;

class StockController extends Controller
{
    /**
     * STOCK LIST PAGE
     */
public function index(Request $request)
{
    $query = Stock::with('product');

    // SEARCH FILTER
    if ($request->filled('search')) {
        $query->whereHas('product', function ($q) use ($request) {
            $q->where('name', 'like', '%' . $request->search . '%');
        });
    }

    // PAGINATION (SEARCH SAFE)
    $stocks = $query
        ->latest()
        ->paginate(100)
        ->appends($request->query());

    // PRODUCTS (for modal dropdown)
    $products = Product::all();

    return view('stock.index', compact('stocks', 'products'));
}   
    /**
     * CREATE PAGE
     */
    public function create()
    {
        $products = Product::all();
        return view('stock.create', compact('products'));
    }

    /**
     * STORE / UPDATE STOCK (SMART METHOD)
     */
    
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity'   => 'required|integer|min:0',
        ]);

        Stock::updateOrCreate(
            ['product_id' => $request->product_id],
            ['quantity'   => $request->quantity]
        );

        return redirect()
            ->route('stock.index')
            ->with('success', 'Stock saved successfully');
    }

    /**
     * EDIT PAGE
     */
    public function edit($id)
    {
        $stock = Stock::with('product')->findOrFail($id);
        $products = Product::all();

        return view('stock.edit', compact('stock', 'products'));
    }

    /**
     * UPDATE STOCK ONLY
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:0',
        ]);

        $stock = Stock::findOrFail($id);

        $stock->update([
            'quantity' => $request->quantity
        ]);

        return redirect()
            ->route('stock.index')
            ->with('success', 'Stock updated successfully');
    }

    /**
     * DELETE STOCK
     */
    public function destroy($id)
    {
        Stock::destroy($id);

        return redirect()
            ->route('stock.index')
            ->with('success', 'Stock deleted successfully');
    }
}