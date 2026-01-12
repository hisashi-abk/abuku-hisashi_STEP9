<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            お問い合わせフォーム
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('contact.store') }}">
                    @csrf

                    <!-- 名前 -->
                    <div class="mb-4">
                        <label for="name" class="block text-gray-700 font-semibold mb-2">名前</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}"
                            class="border border-gray-300 rounded w-full py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                            required>
                        @error('name')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- メールアドレス -->
                    <div class="mb-4">
                        <label for="email" class="block text-gray-700 font-semibold mb-2">メールアドレス</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}"
                            class="border border-gray-300 rounded w-full py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                            required>
                        @error('email')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- お問い合わせ内容 -->
                    <div class="mb-6">
                        <label for="message" class="block text-gray-700 font-semibold mb-2">お問い合わせ内容</label>
                        <textarea id="message" name="message" rows="6"
                            class="border border-gray-300 rounded w-full py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                            required>{{ old('message') }}</textarea>
                        @error('message')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- ボタン -->
                    <div class="flex space-x-4">
                        <button type="submit"
                            class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded">
                            送信
                        </button>
                        <a href="/"
                            class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-6 rounded inline-block">
                            戻る
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
