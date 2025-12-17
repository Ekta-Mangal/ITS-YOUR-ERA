<x-app-layout>
    <!-- Hero Section -->
    <section class="relative w-full min-h-[90vh] flex items-center justify-center overflow-hidden bg-gradient-to-br from-cute-pink-100 via-white to-sky-blue-100">
        <div class="absolute inset-0 opacity-10">
            <div class="absolute top-20 left-10 text-9xl">✨</div>
            <div class="absolute top-40 right-20 text-8xl">🕯️</div>
            <div class="absolute bottom-20 left-1/4 text-7xl">🧸</div>
            <div class="absolute bottom-40 right-10 text-9xl">💝</div>
        </div>
        
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 text-center">
            <div class="mb-8">
                <h1 class="text-6xl md:text-7xl lg:text-8xl font-bold mb-6 bg-gradient-to-r from-cute-pink-600 via-sky-blue-600 to-cute-pink-600 bg-clip-text text-transparent animate-pulse">
                    ✨ Welcome to Your Cute Era ✨
                </h1>
                <p class="text-2xl md:text-3xl text-gray-700 mb-8 font-light">
                    Discover adorable <span class="text-cute-pink-600 font-semibold">aromatic candles</span>, 
                    <span class="text-sky-blue-600 font-semibold">plush toys</span> & 
                    <span class="text-cute-pink-600 font-semibold">cute accessories</span>
                </p>
                <p class="text-lg text-gray-600 mb-12 max-w-2xl mx-auto">
                    Bring joy and warmth to your space with our carefully curated collection of delightful items
                </p>
            </div>

            <div class="flex flex-col sm:flex-row gap-4 justify-center items-center mb-12">
                <a href="{{ route('shop.index') }}" class="group relative overflow-hidden bg-gradient-to-r from-cute-pink-500 to-sky-blue-500 text-white px-10 py-4 rounded-full font-semibold text-lg transition-all duration-300 transform hover:scale-105 hover:shadow-2xl hover:from-cute-pink-600 hover:to-sky-blue-600">
                    <span class="relative z-10 flex items-center gap-2">
                        🛍️ Shop Now
                    </span>
                    <div class="absolute inset-0 bg-gradient-to-r from-sky-blue-500 to-cute-pink-500 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                </a>
                <a href="{{ route('shop.index') }}?q=featured" class="bg-white text-cute-pink-600 px-10 py-4 rounded-full font-semibold text-lg border-2 border-cute-pink-300 hover:bg-cute-pink-50 transition-all duration-300 transform hover:scale-105">
                    ⭐ Featured Items
                </a>
            </div>

            <!-- Scroll Down Indicator -->
            <div class="mt-12 animate-bounce">
                <a href="#categories" class="text-gray-600 hover:text-cute-pink-600 transition">
                    <svg class="w-8 h-8 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
                    </svg>
                </a>
            </div>
        </div>
    </section>

    <!-- Categories Section -->
    <section id="categories" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">
                    Shop by <span class="bg-gradient-to-r from-cute-pink-600 to-sky-blue-600 bg-clip-text text-transparent">Category</span>
                </h2>
                <p class="text-xl text-gray-600">Find your perfect cute companion</p>
            </div>

            @if(isset($categories) && $categories->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
                    @foreach($categories as $category)
                        <a href="{{ route('shop.category', $category->slug) }}" class="group relative overflow-hidden bg-gradient-to-br from-cute-pink-50 to-sky-blue-50 rounded-3xl p-8 shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:scale-105 text-center">
                            <div class="absolute top-4 right-4 text-5xl opacity-20 group-hover:opacity-30 transition-opacity">✨</div>
                            <div class="text-6xl mb-4 transform group-hover:scale-110 transition-transform duration-300">
                                @if(str_contains(strtolower($category->name), 'candle')) 🕯️
                                @elseif(str_contains(strtolower($category->name), 'toy') || str_contains(strtolower($category->name), 'plush')) 🧸
                                @elseif(str_contains(strtolower($category->name), 'accessor')) 💝
                                @else 🛍️
                                @endif
                            </div>
                            <h3 class="text-2xl font-bold text-gray-800 mb-3 group-hover:text-cute-pink-600 transition-colors">
                                {{ $category->name }}
                            </h3>
                            <p class="text-gray-600">{{ Str::limit($category->description ?? 'Explore our collection', 80) }}</p>
                            <div class="mt-6 inline-block text-cute-pink-600 font-semibold group-hover:text-sky-blue-600 transition-colors">
                                Shop Now →
                            </div>
                        </a>
                    @endforeach
                </div>
            @else
                <div class="text-center py-12">
                    <div class="text-6xl mb-4">🛍️</div>
                    <p class="text-gray-500 text-lg">Categories coming soon!</p>
                </div>
            @endif
        </div>
    </section>

    <!-- Featured Products Section -->
    @if(isset($featuredProducts) && $featuredProducts->count() > 0)
    <section class="py-20 bg-gradient-to-br from-cute-pink-50 via-white to-sky-blue-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">
                    ⭐ <span class="bg-gradient-to-r from-cute-pink-600 to-sky-blue-600 bg-clip-text text-transparent">Featured Products</span>
                </h2>
                <p class="text-xl text-gray-600">Handpicked favorites just for you</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                @foreach($featuredProducts as $product)
                    <x-product-card :product="$product" />
                @endforeach
            </div>

            <div class="text-center mt-12">
                <a href="{{ route('shop.index') }}" class="inline-block bg-gradient-to-r from-cute-pink-500 to-sky-blue-500 text-white px-10 py-4 rounded-full font-semibold text-lg hover:from-cute-pink-600 hover:to-sky-blue-600 transition-all duration-300 transform hover:scale-105 shadow-lg">
                    View All Products →
                </a>
            </div>
        </div>
    </section>
    @endif

    <!-- Why Choose Us Section -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">
                    Why Shop With <span class="bg-gradient-to-r from-cute-pink-600 to-sky-blue-600 bg-clip-text text-transparent">Us</span>
                </h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="text-center p-8 rounded-2xl bg-gradient-to-br from-cute-pink-50 to-transparent hover:shadow-lg transition-shadow">
                    <div class="text-5xl mb-4">🚚</div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Fast Shipping</h3>
                    <p class="text-gray-600">Quick and secure delivery to your doorstep</p>
                </div>
                <div class="text-center p-8 rounded-2xl bg-gradient-to-br from-sky-blue-50 to-transparent hover:shadow-lg transition-shadow">
                    <div class="text-5xl mb-4">💝</div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Quality Guaranteed</h3>
                    <p class="text-gray-600">Only the cutest and highest quality items</p>
                </div>
                <div class="text-center p-8 rounded-2xl bg-gradient-to-br from-cute-pink-50 to-transparent hover:shadow-lg transition-shadow">
                    <div class="text-5xl mb-4">❤️</div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Made with Love</h3>
                    <p class="text-gray-600">Every item is carefully selected with care</p>
                </div>
            </div>
        </div>
    </section>
</x-app-layout>
