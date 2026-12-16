<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\StockIn;
use App\Models\StockOut;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalProducts = Product::count();
        $totalCategories = Category::count();
        $totalStock = Product::sum('quantity');

        $totalStockIn = StockIn::sum('quantity');
        $totalStockOut = StockOut::sum('quantity');

        $lowStock = Product::where('quantity', '<=', 5)->count();

        return view('dashboard', compact(
            'totalProducts',
            'totalCategories',
            'totalStock',
            'totalStockIn',
            'totalStockOut',
            'lowStock'
        ));
    }
}
