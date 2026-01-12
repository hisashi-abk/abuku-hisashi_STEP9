<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\MyPageController;
use Illuminate\Support\Facades\Route;

// 商品一覧（トップページ）
Route::get('/', [ProductController::class, 'index'])->name('products.index');

// お問い合わせ
Route::get('/contact', [ContactController::class, 'create'])
    ->name('contact.create');
Route::post('/contact', [ContactController::class, 'store'])
    ->name('contact.store');

// 認証が必要なルート
Route::middleware('auth')->group(function () {
    // マイページ
    Route::get('/mypage', [MyPageController::class, 'index'])->name('mypage');

    // 商品登録
    Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');

    // 商品編集・削除
    Route::get('/products/{id}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{id}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{id}', [ProductController::class, 'destroy'])->name('products.destroy');

    // 購入機能
    Route::get('/sales/{productId}/create', [SaleController::class, 'create'])->name('sales.create');
    Route::post('/sales/{productId}', [SaleController::class, 'store'])->name('sales.store');

    // お気に入り機能
    Route::post('/likes/{productId}', [LikeController::class, 'store'])->name('likes.store');
    Route::delete('/likes/{productId}', [LikeController::class, 'destroy'])->name('likes.destroy');

    // プロフィール
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// 商品詳細（認証不要、/products/createより後に定義）
Route::get('/products/{id}', [ProductController::class, 'show'])->name('products.show');

require __DIR__ . '/auth.php';
