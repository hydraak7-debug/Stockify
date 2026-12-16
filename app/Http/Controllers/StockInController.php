<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockIn;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class StockInController extends Controller
{
    public function index(): View
    {
        $stockIns = StockIn::with('product')->latest()->get();

        return view('stock-ins.index', compact('stockIns'));
    }

    public function create(): View
    {
        $products = Product::all();

        return view('stock-ins.create', compact('products'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string',
        ]);

        DB::transaction(function () use ($validated) {
            $product = Product::whereKey($validated['product_id'])
                ->lockForUpdate()
                ->firstOrFail();

            StockIn::create($validated);

            $product->increment('quantity', $validated['quantity']);
        });

        return redirect()->route('stock-ins.index')
            ->with('success', 'Stock added successfully!');
    }
}
