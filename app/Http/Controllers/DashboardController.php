<?php
namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();
        $totalCategories = Category::count();
        $totalStockValue = Product::sum(\DB::raw('quantity * unit_price'));

        $lowStockProducts = Product::with('category')
            ->whereColumn('quantity', '<=', 'min_stock_level')->where('quantity', '>', 0)
            ->get();

        $outOfStockCount = Product::where('quantity', '<=', 0)->count();
        $lowStockCount = $lowStockProducts->count();

        return view('dashboard', compact(
            'totalProducts',
            'totalCategories',
            'totalStockValue',
            'lowStockProducts',
            'lowStockCount',
            'outOfStockCount'
        ));
    }
}