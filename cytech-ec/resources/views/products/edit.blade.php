<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            出品商品編集
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                <!-- 商品情報表示 -->
                <div class="mb-6 bg-gray-50 p-4 rounded">
                    <h3 class="text-lg font-semibold mb-2">現在の商品情報</h3>
                    <p class="text-gray-600">商品名: {{ $product->product_name }}</p>
                    <p class="text-gray-600">価格: ¥{{ number_format($product->price) }}</p>
                </div>

                <!-- 編集フォーム -->
                <form method="POST" action="{{ route('products.update', $product->id) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <!-- 商品名 -->
                    <div class="mb-4">
                        <label for="product_name" class="block text-gray-700 font-semibold mb-2">商品名</label>
                        <input type="text" id="product_name" name="product_name"
                            value="{{ old('product_name', $product->product_name) }}"
                            class="border border-gray-300 rounded w-full py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                            required>
                        @error('product_name')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- 価格 -->
                    <div class="mb-4">
                        <label for="price" class="block text-gray-700 font-semibold mb-2">価格</label>
                        <input type="number" id="price" name="price" value="{{ old('price', $product->price) }}"
                            min="0"
                            class="border border-gray-300 rounded w-full py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                            required>
                        @error('price')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- 商品説明 -->
                    <div class="mb-4">
                        <label for="description" class="block text-gray-700 font-semibold mb-2">商品説明</label>
                        <textarea id="description" name="description" rows="4"
                            class="border border-gray-300 rounded w-full py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                            required>{{ old('description', $product->description) }}</textarea>
                        @error('description')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- 在庫数 -->
                    <div class="mb-4">
                        <label for="stock" class="block text-gray-700 font-semibold mb-2">在庫数</label>
                        <input type="number" id="stock" name="stock" value="{{ old('stock', $product->stock) }}"
                            min="0"
                            class="border border-gray-300 rounded w-full py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                            required>
                        @error('stock')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- 商品画像 -->
                    <div class="mb-6">
                        <label for="img_path" class="block text-gray-700 font-semibold mb-2">商品画像</label>
                        <p class="text-gray-500 text-sm mb-2">現在の画像: {{ $product->img_path }}</p>
                        <input type="file" id="img_path" name="img_path" accept="image/*"
                            class="border border-gray-300 rounded w-full py-2 px-3">
                        <p class="text-gray-500 text-sm mt-1">※ 新しい画像をアップロードする場合のみ選択してください</p>
                        @error('img_path')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- ボタン -->
                    <div class="flex space-x-4">
                        <button type="submit"
                            class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded">
                            更新
                        </button>
                        <a href="{{ route('mypage') }}"
                            class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-6 rounded inline-block">
                            戻る
                        </a>
                    </div>
                </form>

                <!-- 削除フォーム -->
                <form method="POST" action="{{ route('products.destroy', $product->id) }}" class="mt-6"
                    onsubmit="return confirm('本当に削除しますか？');">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-6 rounded w-full">
                        削除する
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
