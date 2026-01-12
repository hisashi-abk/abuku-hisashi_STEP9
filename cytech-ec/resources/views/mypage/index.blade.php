<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            マイページ
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- ユーザー情報 -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-semibold">ユーザー情報</h3>
                    <a href="{{ route('profile.edit') }}"
                        class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                        アカウント編集
                    </a>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-gray-600">ユーザー名</p>
                        <p class="font-semibold">{{ $user->name }}</p>
                    </div>
                    <div>
                        <p class="text-gray-600">名前</p>
                        <p class="font-semibold">{{ $user->name_kanji }}</p>
                    </div>
                    <div>
                        <p class="text-gray-600">カナ</p>
                        <p class="font-semibold">{{ $user->name_kana }}</p>
                    </div>
                    <div>
                        <p class="text-gray-600">Eメール</p>
                        <p class="font-semibold">{{ $user->email }}</p>
                    </div>
                </div>
            </div>

            <!-- 出品商品 -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-semibold">出品商品</h3>
                    <a href="{{ route('products.create') }}"
                        class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                        新規登録
                    </a>
                </div>

                @if ($myProducts->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">商品番号
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">商品名</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">商品説明
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">料金(¥)
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">操作</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach ($myProducts as $product)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $product->id }}</td>
                                        <td class="px-6 py-4">{{ $product->product_name }}</td>
                                        <td class="px-6 py-4">{{ Str::limit($product->description, 30) }}</td>
                                        <td class="px-6 py-4">{{ number_format($product->price) }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <a href="{{ route('products.edit', $product->id) }}"
                                                class="bg-green-500 hover:bg-green-700 text-white font-bold py-1 px-3 rounded text-sm">
                                                詳細
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-gray-600 text-center py-4">出品商品はありません</p>
                @endif
            </div>

            <!-- 購入した商品 -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold mb-4">購入した商品</h3>

                @if ($purchasedProducts->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">商品名</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">商品説明
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">料金(¥)
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">個数</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach ($purchasedProducts as $sale)
                                    <tr>
                                        <td class="px-6 py-4">{{ $sale->product->product_name }}</td>
                                        <td class="px-6 py-4">{{ Str::limit($sale->product->description, 30) }}</td>
                                        <td class="px-6 py-4">{{ number_format($sale->product->price) }}</td>
                                        <td class="px-6 py-4">{{ $sale->quantity }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-gray-600 text-center py-4">購入履歴はありません</p>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>

