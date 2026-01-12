<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MyPageController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // 出品商品を取得
        $myProducts = Product::where('user_id', $user->id)
                             ->with('company')
                             ->orderBy('created_at', 'desc')
                             ->get();

        // 購入した商品を取得
        $purchasedProducts = Sale::where('user_id', $user->id)
                                 ->with(['product.company'])
                                 ->orderBy('created_at', 'desc')
                                 ->get();

        return view('mypage.index', compact('user', 'myProducts', 'purchasedProducts'));
    }
}




