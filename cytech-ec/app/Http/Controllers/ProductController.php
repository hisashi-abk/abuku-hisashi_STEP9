<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Product;
use App\Models\Like;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('company');

        // 商品名検索
        if ($request->filled('product_name')) {
            $query->where('product_name', 'like', '%' . $request->product_name . '%');
        }

        // 最低価格検索
        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }

        // 最高価格検索
        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        $products = $query->paginate(12)->withQueryString();

        return view('products.index', compact('products'));
    }

    public function show($id)
    {
        $product = Product::with(['company', 'user'])->findOrFail($id);

        $isLiked = false;
        if (Auth::check()) {
            $isLiked = Like::where('user_id', Auth::id())
                ->where('product_id', $id)
                ->exists();
        }

        return view('products.show', compact('product', 'isLiked'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(StoreProductRequest $request)
    {
        $imgPath = 'default.jpg';
        if ($request->hasFile('img_path')) {
            $imgPath = $request->file('img_path')->store('products', 'public');
        }

        $data = $request->validated();
        $data['user_id'] = Auth::id();
        $data['company_id'] = Auth::user()->company_id ?? 1;
        $data['img_path'] = $imgPath;

        Product::createProduct($data);

        return redirect()->route('mypage')->with('success', '商品を登録しました');
    }

    /**
     * 商品編集画面を表示
     */
    public function edit($id)
    {
        $product = Product::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        return view('products.edit', compact('product'));
    }

    /**
     * 商品を更新
     */
    public function update(UpdateProductRequest $request, $id)
    {
        $product = Product::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $imgPath = $product->img_path;
        if ($request->hasFile('img_path')) {
            $imgPath = $request->file('img_path')->store('products', 'public');
        }

        $data = $request->validated();
        $data['img_path'] = $imgPath;

        Product::updateProduct($id, Auth::id(), $data);

        return redirect()->route('mypage')->with('success', '商品を更新しました');
    }

    /**
     * 商品を削除
     */
    public function destroy($id)
    {
        Product::deleteProduct($id, Auth::id());

        return redirect()->route('mypage')->with('success', '商品を削除しました');
    }
}
