<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockAdjustment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StockController extends Controller
{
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
            'reason' => 'required|string|max:255',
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
                'reason' => $request->reason,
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
