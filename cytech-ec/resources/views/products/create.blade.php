<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            商品登録
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data">
                    @csrf

                    <!-- 商品名 -->
                    <div class="mb-4">
                        <label for="product_name" class="block text-gray-700 font-semibold mb-2">商品名</label>
                        <input type="text" id="product_name" name="product_name" value="{{ old('product_name') }}"
                               class="border border-gray-300 rounded w-full py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                        @error('product_name')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- 価格 -->
                    <div class="mb-4">
                        <label for="price" class="block text-gray-700 font-semibold mb-2">価格</label>
                        <input type="number" id="price" name="price" value="{{ old('price') }}" min="0"
                               class="border border-gray-300 rounded w-full py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                        @error('price')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- 商品説明 -->
                    <div class="mb-4">
                        <label for="description" class="block text-gray-700 font-semibold mb-2">商品説明</label>
                        <textarea id="description" name="description" rows="4"
                                  class="border border-gray-300 rounded w-full py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500" required>{{ old('description') }}</textarea>
                        @error('description')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- 在庫数 -->
                    <div class="mb-4">
                        <label for="stock" class="block text-gray-700 font-semibold mb-2">在庫数</label>
                        <input type="number" id="stock" name="stock" value="{{ old('stock') }}" min="0"
                               class="border border-gray-300 rounded w-full py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                        @error('stock')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- 商品画像 -->
                    <div class="mb-6">
                        <label for="img_path" class="block text-gray-700 font-semibold mb-2">商品画像</label>
                        <input type="file" id="img_path" name="img_path" accept="image/*"
                               class="border border-gray-300 rounded w-full py-2 px-3">
                        <p class="text-gray-500 text-sm mt-1">※ 画像は任意です（最大2MB）</p>
                        @error('img_path')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- ボタン -->
                    <div class="flex space-x-4">
                        <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded">
                            登録
                        </button>
                        <a href="{{ route('mypage') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-6 rounded inline-block">
                            戻る
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
