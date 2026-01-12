<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            商品一覧
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- 成功メッセージ -->
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                    {{ session('success') }}
                </div>
            @endif

            <!-- 検索フォーム -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                <form method="GET" action="/" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-gray-700 mb-2">商品名</label>
                        <input type="text" name="product_name" value="{{ request('product_name') }}"
                               placeholder="商品名で検索"
                               class="border rounded w-full py-2 px-3">
                    </div>
                    <div>
                        <label class="block text-gray-700 mb-2">最低価格</label>
                        <input type="number" name="min_price" value="{{ request('min_price') }}"
                               placeholder="最低価格"
                               class="border rounded w-full py-2 px-3">
                    </div>
                    <div>
                        <label class="block text-gray-700 mb-2">最高価格</label>
                        <input type="number" name="max_price" value="{{ request('max_price') }}"
                               placeholder="最高価格"
                               class="border rounded w-full py-2 px-3">
                    </div>
                    <div class="flex items-end space-x-2">
                        <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded">
                            検索
                        </button>
                        <a href="/" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-6 rounded">
                            リセット
                        </a>
                    </div>
                </form>
            </div>

            <!-- 商品一覧 -->
            @if($products->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">
                    @foreach($products as $product)
                        <div class="bg-white rounded-lg shadow-md overflow-hidden">
                            <!-- 商品画像 -->
                            <div class="bg-gray-200 h-48 flex items-center justify-center">
                                <span class="text-gray-400">No Image</span>
                            </div>

                            <!-- 商品情報 -->
                            <div class="p-4">
                                <h3 class="font-semibold text-lg mb-2">{{ $product->product_name }}</h3>
                                <p class="text-blue-600 font-bold text-xl mb-2">¥{{ number_format($product->price) }}</p>
                                <p class="text-gray-600 text-sm mb-4">{{ $product->company->company_name }}</p>

                                <a href="{{ route('products.show', $product->id) }}"
                                   class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded w-full text-center block">
                                    詳細
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- ページネーション -->
                <div class="mt-6">
                    {{ $products->links() }}
                </div>
            @else
                <div class="bg-white rounded-lg shadow-md p-8 text-center">
                    <p class="text-gray-600 text-lg">商品が見つかりませんでした。</p>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>




