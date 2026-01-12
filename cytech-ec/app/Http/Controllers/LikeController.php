<?php

namespace App\Http\Controllers;

use App\Models\Like;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LikeController extends Controller
{
    public function store($productId)
    {
        $existingLike = Like::where('user_id', Auth::id())
                           ->where('product_id', $productId)
                           ->first();

        if ($existingLike) {
            return response()->json(['message' => '既にお気に入りに登録されています'], 400);
        }

        Like::create([
            'user_id' => Auth::id(),
            'product_id' => $productId,
        ]);

        return response()->json(['message' => 'お気に入りに追加しました'], 200);
    }

    public function destroy($productId)
    {
        $like = Like::where('user_id', Auth::id())
                   ->where('product_id', $productId)
                   ->first();

        if (!$like) {
            return response()->json(['message' => 'お気に入りに登録されていません'], 400);
        }

        $like->delete();

        return response()->json(['message' => 'お気に入りから削除しました'], 200);
    }
}




