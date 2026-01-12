<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            ['product_name' => 'タブレット', 'price' => 25000, 'stock' => 200, 'description' => '軽量です'],
            ['product_name' => 'イヤホン', 'price' => 1000, 'stock' => 150, 'description' => 'ワイヤレスです。'],
            ['product_name' => 'ノートPC', 'price' => 80000, 'stock' => 50, 'description' => '高性能です'],
            ['product_name' => 'デスク', 'price' => 30000, 'stock' => 20, 'description' => '昇降できます'],
            ['product_name' => '鉛筆', 'price' => 200, 'stock' => 500, 'description' => '描きやすい鉛筆です'],
            ['product_name' => 'マウス', 'price' => 3000, 'stock' => 100, 'description' => 'ワイヤレスマウス'],
            ['product_name' => 'キーボード', 'price' => 8000, 'stock' => 80, 'description' => 'メカニカルキーボード'],
            ['product_name' => 'モニター', 'price' => 35000, 'stock' => 40, 'description' => '27インチモニター'],
        ];

        $users = User::all();

        foreach ($users as $user) {
            // 各ユーザーが2-3商品を出品
            $productCount = rand(2, 3);
            $selectedProducts = array_rand($products, $productCount);

            if (!is_array($selectedProducts)) {
                $selectedProducts = [$selectedProducts];
            }

            foreach ($selectedProducts as $index) {
                $product = $products[$index];
                Product::create([
                    'user_id' => $user->id,
                    'company_id' => $user->company_id,
                    'product_name' => $product['product_name'],
                    'price' => $product['price'],
                    'stock' => $product['stock'],
                    'description' => $product['description'],
                    'img_path' => 'default.jpg',
                ]);
            }
        }
    }
}








