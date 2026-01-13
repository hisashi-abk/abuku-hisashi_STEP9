<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'company_id',
        'product_name',
        'price',
        'stock',
        'description',
        'img_path',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'stock' => 'integer',
        ];
    }

    /**
     * Get the user that owns the product.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the company that owns the product.
     */
    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    /**
     * Get the sales for the product.
     */
    public function sales()
    {
        return $this->hasMany(Sale::class);
    }

    /**
     * Get the likes for the product.
     */
    public function likes()
    {
        return $this->hasMany(Like::class);
    }

    /**
     * Get the users who have liked the product.
     */
    public function likedByUsers()
    {
        return $this->belongsToMany(User::class, 'likes');
    }

    /**
     * 商品を作成
     *
     * @param array $data
     * @return Product
     */
    public static function createProduct(array $data)
    {
        return self::create($data);
    }

    /**
     * 商品を更新
     *
     * @param int $id
     * @param int $userId
     * @param array $data
     * @return Product
     */
    public static function updateProduct(int $id, int $userId, array $data)
    {
        $product = self::where('id', $id)
            ->where('user_id', $userId)
            ->firstOrFail();

        $product->update($data);

        return $product;
    }

    /**
     * 商品を削除
     *
     * @param int $id
     * @param int $userId
     * @return bool
     */
    public static function deleteProduct(int $id, int $userId)
    {
        $product = self::where('id', $id)
            ->where('user_id', $userId)
            ->firstOrFail();

        return $product->delete();
    }
}









