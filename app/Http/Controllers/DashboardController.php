<?php
namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\StockAdjustment;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();
        $totalCategories = Category::count();
        $totalStockValue = Product::sum(\DB::raw('quantity * unit_price'));

        $lowStockProducts = Product::with('category')
            ->whereColumn('quantity', '<=', 'min_stock_level')
            ->orderBy('quantity', 'asc')
            ->get();

        $outOfStockCount = Product::where('quantity', '<=', 0)->count();
        $lowStockCount = $lowStockProducts->where('quantity', '>', 0)->count();

        // Stock Movement Chart Data (Last 7 Days)
        $chartLabels = [];
        $chartInData = [];
        $chartOutData = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $chartLabels[] = $date->format('d/m');

            $chartInData[] = StockAdjustment::whereDate('created_at', $date->toDateString())
                ->where('type', 'in')
                ->sum('amount');

            $chartOutData[] = StockAdjustment::whereDate('created_at', $date->toDateString())
                ->where('type', 'out')
                ->sum('amount');
        }

        return view('dashboard', compact(
            'totalProducts',
            'totalCategories',
            'totalStockValue',
            'lowStockProducts',
            'lowStockCount',
            'lowStockCount',
            'outOfStockCount',
            'chartLabels',
            'chartInData',
            'chartOutData'
        ));
    }
}