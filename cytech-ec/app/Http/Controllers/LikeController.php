<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLikeRequest;
use App\Models\Like;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LikeController extends Controller
{
    public function store(StoreLikeRequest $request, $productId)
    {
        try {
            Like::addLike(Auth::id(), $productId);
            return response()->json(['message' => 'お気に入りに追加しました'], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    public function destroy($productId)
    {
        try {
            Like::removeLike(Auth::id(), $productId);
            return response()->json(['message' => 'お気に入りから削除しました'], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }
}




