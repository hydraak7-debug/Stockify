<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockOut;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class StockOutController extends Controller
{
    public function index(): View
    {
        $stockOuts = StockOut::with('product')->latest()->get();

        return view('stock-outs.index', compact('stockOuts'));
    }

    public function create(): View
    {
        $products = Product::all();

        return view('stock-outs.create', compact('products'));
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

            if ($product->quantity < $validated['quantity']) {
                throw ValidationException::withMessages([
                    'quantity' => 'Insufficient stock. Available stock: ' . $product->quantity,
                ]);
            }

            StockOut::create($validated);

            $product->decrement('quantity', $validated['quantity']);
        });

        return redirect()->route('stock-outs.index')
            ->with('success', 'Stock removed successfully!');
    }
}
