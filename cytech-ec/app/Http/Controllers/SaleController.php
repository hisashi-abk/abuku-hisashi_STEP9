<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSaleRequest;
use App\Models\Product;
use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SaleController extends Controller
{
    public function create($productId)
    {
        $product = Product::with('company')->findOrFail($productId);
        return view('sales.create', compact('product'));
    }

    public function store(StoreSaleRequest $request, $productId)
    {
        Sale::createWithStockUpdate(Auth::id(), $productId, $request->validated()['quantity']);

        return redirect('/')->with('success', '購入が完了しました');
    }
}



