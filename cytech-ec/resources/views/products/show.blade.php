<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            商品詳細
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                <h1 class="text-3xl font-bold mb-4">{{ $product->product_name }}</h1>
                <p class="text-gray-600 mb-4">説明: {{ $product->description }}</p>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- 商品画像 -->
                    <div>
                        <div class="bg-gray-200 h-96 flex items-center justify-center rounded">
                            <span class="text-gray-400 text-xl">No Image</span>
                        </div>
                    </div>

                    <!-- 商品情報 -->
                    <div>
                        <div class="mb-4">
                            <p class="text-blue-600 font-bold text-2xl mb-2">金額: ¥{{ number_format($product->price) }}</p>
                            <p class="text-gray-600 mb-1">残り: {{ $product->stock }}</p>
                            <p class="text-gray-600 mb-4">会社: {{ $product->company->company_name }}</p>
                        </div>

                        <!-- お気に入りボタン -->
                        @auth
                        <div class="mb-4">
                            <button id="likeButton" class="flex items-center space-x-2 text-gray-700 hover:text-red-500" onclick="toggleLike()">
                                <svg id="heartIcon" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6"
                                     fill="{{ $isLiked ? 'red' : 'none' }}" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                </svg>
                                <span id="likeText">{{ $isLiked ? 'お気に入り済み' : 'お気に入りに追加' }}</span>
                            </button>
                        </div>
                        @else
                        <div class="mb-4">
                            <a href="{{ route('login') }}" class="flex items-center space-x-2 text-gray-700 hover:text-red-500">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                </svg>
                                <span>お気に入りに追加（要ログイン）</span>
                            </a>
                        </div>
                        @endauth

                        <!-- アクションボタン -->
                        <div class="space-y-3">
                            @auth
                            <a href="{{ route('sales.create', $product->id) }}"
                               class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded w-full text-center block">
                                カートに追加する
                            </a>
                            @else
                            <a href="{{ route('login') }}"
                               class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded w-full text-center block">
                                カートに追加する（要ログイン）
                            </a>
                            @endauth

                            <a href="/"
                               class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-3 px-6 rounded w-full text-center block">
                                戻る
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @auth
    <script>
    let isLiked = {{ $isLiked ? 'true' : 'false' }};
    const productId = {{ $product->id }};

    function toggleLike() {
        const url = `/likes/${productId}`;
        const method = isLiked ? 'DELETE' : 'POST';

        fetch(url, {
            method: method,
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            isLiked = !isLiked;
            const heartIcon = document.getElementById('heartIcon');
            const likeText = document.getElementById('likeText');

            heartIcon.setAttribute('fill', isLiked ? 'red' : 'none');
            likeText.textContent = isLiked ? 'お気に入り済み' : 'お気に入りに追加';

            // メッセージ表示（オプション）
            alert(data.message);
        })
        .catch(error => {
            console.error('Error:', error);
            alert('エラーが発生しました');
        });
    }
    </script>
    @endauth
</x-app-layout>
