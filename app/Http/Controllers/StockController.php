<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\StockAdjustment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StockController extends Controller
{
    public function bulkEdit(Category $category)
    {
        $products = $category->products()->orderBy('name')->get();
        return view('stock.bulk-adjust', compact('category', 'products'));
    }

    public function bulkUpdate(Request $request)
    {
        $request->validate([
            'adjustments' => 'required|array',
            'adjustments.*.product_id' => 'required|exists:products,id',
            'adjustments.*.amount' => 'nullable|integer',
            'adjustments.*.reason' => 'nullable|string|max:255',
        ]);

        $count = 0;

        DB::transaction(function () use ($request, &$count) {
            foreach ($request->adjustments as $adj) {
                // Skip if amount is null or 0
                if (empty($adj['amount']) || $adj['amount'] == 0) {
                    continue;
                }

                $product = Product::findOrFail($adj['product_id']);
                $amount = abs($adj['amount']);
                $type = $adj['amount'] > 0 ? 'in' : 'out';
                $reason = $adj['reason'] ?? '-';

                if ($type === 'in') {
                    $product->increment('quantity', $amount);
                } else {
                    $product->decrement('quantity', $amount);
                }

                StockAdjustment::create([
                    'product_id' => $product->id,
                    'user_id' => Auth::id(),
                    'type' => $type,
                    'amount' => $amount,
                    'reason' => $reason,
                ]);

                $count++;
            }
        });

        return redirect()->route('categories.index')->with('success', "ปรับปรุงสต๊อกสำเร็จ $count รายการ");
    }
    public function create(Product $product)
    {
        return view('stock.adjust', compact('product'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'type' => 'required|in:in,out',
            'amount' => 'required|integer|min:1',
            'reason' => 'nullable|string|max:255',
        ]);

        DB::transaction(function () use ($request) {
            $product = Product::findOrFail($request->product_id);

            if ($request->type === 'in') {
                $product->increment('quantity', $request->amount);
            } else {
                $product->decrement('quantity', $request->amount);
            }

            StockAdjustment::create([
                'product_id' => $request->product_id,
                'user_id' => Auth::id(),
                'type' => $request->type,
                'amount' => $request->amount,
                'reason' => $request->reason ?? '-',
            ]);
        });

        return redirect()->route('products.index')->with('success', 'ปรับปรุงสต๊อกเรียบร้อยแล้ว');
    }

    public function history()
    {
        $adjustments = StockAdjustment::with(['product', 'user'])->latest()->paginate(20);
        return view('stock.history', compact('adjustments'));
    }
}
