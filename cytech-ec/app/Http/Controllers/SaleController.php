<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    public function create($productId)
    {
        $product = Product::with('company')->findOrFail($productId);
        return view('sales.create', compact('product'));
    }

    public function store(Request $request, $productId)
    {
        $product = Product::findOrFail($productId);

        $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:' . $product->stock],
        ], [
            'quantity.required' => '個数を入力してください',
            'quantity.integer' => '個数は整数で入力してください',
            'quantity.min' => '個数は1以上で入力してください',
            'quantity.max' => '在庫数を超えています。在庫: ' . $product->stock,
        ]);

        DB::transaction(function () use ($request, $productId, $product) {
            Sale::create([
                'user_id' => Auth::id(),
                'product_id' => $productId,
                'quantity' => $request->quantity,
            ]);

            $product->decrement('stock', $request->quantity);
        });

        return redirect('/')->with('success', '購入が完了しました');
    }
}



