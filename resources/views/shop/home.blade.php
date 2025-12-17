<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Welcome to Our Cute Store') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Hero Section -->
            <div class="bg-gradient-to-r from-cute-pink-200 to-sky-blue-200 rounded-3xl p-8 mb-12 text-center">
                <h1 class="text-5xl font-bold text-white mb-4">✨ Welcome to Your Cute Era ✨</h1>
                <p class="text-xl text-white/90 mb-6">Discover adorable candles, plushies & accessories</p>
                <a href="{{ route('shop.index') }}" class="inline-block bg-white text-cute-pink-600 px-8 py-3 rounded-full font-semibold hover:bg-cute-pink-50 transition">
                    Shop Now
                </a>
            </div>

            <!-- Categories -->
            @if($categories->count() > 0)
            <div class="mb-12">
                <h2 class="text-3xl font-bold text-gray-800 mb-6">Shop by Category</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach($categories as $category)
                        <a href="{{ route('shop.category', $category->slug) }}" class="bg-white rounded-2xl p-6 shadow-lg hover:shadow-xl transition text-center group">
                            <div class="text-4xl mb-3">🕯️</div>
                            <h3 class="text-xl font-semibold text-gray-800 group-hover:text-cute-pink-600 transition">{{ $category->name }}</h3>
                            <p class="text-gray-600 mt-2">{{ Str::limit($category->description, 60) }}</p>
                        </a>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Featured Products -->
            @if($featuredProducts->count() > 0)
            <div>
                <h2 class="text-3xl font-bold text-gray-800 mb-6">Featured Products</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($featuredProducts as $product)
                        <x-product-card :product="$product" />
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>
</x-app-layout>
