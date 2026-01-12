<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            購入画面
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                <h3 class="text-2xl font-bold mb-4">商品名: {{ $product->product_name }}</h3>
                <p class="text-gray-600 mb-6">説明: {{ $product->description }}</p>

                <!-- 商品画像 -->
                <div class="mb-6">
                    <div class="bg-gray-200 h-64 flex items-center justify-center rounded">
                        <span class="text-gray-400 text-lg">No Image</span>
                    </div>
                </div>

                <!-- 購入フォーム -->
                <form method="POST" action="{{ route('sales.store', $product->id) }}" class="space-y-6">
                    @csrf

                    <!-- 個数入力 -->
                    <div>
                        <label for="quantity" class="block text-gray-700 font-semibold mb-2">個数</label>
                        <input
                            type="number"
                            id="quantity"
                            name="quantity"
                            value="{{ old('quantity', 1) }}"
                            min="1"
                            max="{{ $product->stock }}"
                            class="border border-gray-300 rounded w-full py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                            required>
                        @error('quantity')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- 商品情報 -->
                    <div class="bg-gray-50 p-4 rounded">
                        <p class="text-lg font-semibold mb-2">金額: ¥{{ number_format($product->price) }}</p>
                        <p class="text-gray-600 mb-1">残り: {{ $product->stock }}</p>
                        <p class="text-gray-600">会社: {{ $product->company->company_name }}</p>
                    </div>

                    <!-- ボタン -->
                    <div class="flex space-x-4">
                        <button
                            type="submit"
                            class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-3 px-8 rounded">
                            購入する
                        </button>
                        <a
                            href="{{ route('products.show', $product->id) }}"
                            class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-3 px-8 rounded inline-block">
                            戻る
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
