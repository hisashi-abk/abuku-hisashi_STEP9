<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Sale extends Model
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
        'quantity',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
        ];
    }

    /**
     * Get the user that owns the sale.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the product that owns the sale.
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * 購入処理を実行（在庫更新を含むトランザクション）
     *
     * @param int $userId
     * @param int $productId
     * @param int $quantity
     * @return Sale
     */
    public static function createWithStockUpdate(int $userId, int $productId, int $quantity)
    {
        return DB::transaction(function () use ($userId, $productId, $quantity) {
            $sale = self::create([
                'user_id' => $userId,
                'product_id' => $productId,
                'quantity' => $quantity,
            ]);

            $product = Product::findOrFail($productId);
            $product->decrement('stock', $quantity);

            return $sale;
        });
    }
}









