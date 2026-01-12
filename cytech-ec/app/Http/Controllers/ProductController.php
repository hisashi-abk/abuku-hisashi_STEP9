<?php

namespace App\Http\Controllers;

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

    public function store(Request $request)
    {
        $request->validate([
            'product_name' => ['required', 'string', 'max:255'],
            'price' => ['required', 'integer', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'description' => ['required', 'string'],
            'img_path' => ['nullable', 'image', 'max:2048'],
        ]);

        $imgPath = 'default.jpg';
        if ($request->hasFile('img_path')) {
            $imgPath = $request->file('img_path')->store('products', 'public');
        }

        Product::create([
            'user_id' => Auth::id(),
            'company_id' => Auth::user()->company_id ?? 1,
            'product_name' => $request->product_name,
            'price' => $request->price,
            'stock' => $request->stock,
            'description' => $request->description,
            'img_path' => $imgPath,
        ]);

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
    public function update(Request $request, $id)
    {
        $product = Product::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $request->validate([
            'product_name' => ['required', 'string', 'max:255'],
            'price' => ['required', 'integer', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'description' => ['required', 'string'],
            'img_path' => ['nullable', 'image', 'max:2048'],
        ]);

        $imgPath = $product->img_path;
        if ($request->hasFile('img_path')) {
            $imgPath = $request->file('img_path')->store('products', 'public');
        }

        $product->update([
            'product_name' => $request->product_name,
            'price' => $request->price,
            'stock' => $request->stock,
            'description' => $request->description,
            'img_path' => $imgPath,
        ]);

        return redirect()->route('mypage')->with('success', '商品を更新しました');
    }

    /**
     * 商品を削除
     */
    public function destroy($id)
    {
        $product = Product::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $product->delete();

        return redirect()->route('mypage')->with('success', '商品を削除しました');
    }
}
