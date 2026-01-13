<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Like extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'product_id',
    ];

    /**
     * Get the user that owns the like.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the product that owns the like.
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * お気に入りを追加
     *
     * @param int $userId
     * @param int $productId
     * @return Like
     * @throws \Exception
     */
    public static function addLike(int $userId, int $productId)
    {
        $existingLike = self::where('user_id', $userId)
            ->where('product_id', $productId)
            ->first();

        if ($existingLike) {
            throw new \Exception('既にお気に入りに登録されています');
        }

        return self::create([
            'user_id' => $userId,
            'product_id' => $productId,
        ]);
    }

    /**
     * お気に入りを削除
     *
     * @param int $userId
     * @param int $productId
     * @return bool
     * @throws \Exception
     */
    public static function removeLike(int $userId, int $productId)
    {
        $like = self::where('user_id', $userId)
            ->where('product_id', $productId)
            ->first();

        if (!$like) {
            throw new \Exception('お気に入りに登録されていません');
        }

        return $like->delete();
    }
}









