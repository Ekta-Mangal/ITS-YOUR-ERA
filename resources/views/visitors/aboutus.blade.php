<x-app-layout>
    <div class="py-20 bg-gradient-to-br from-cute-pink-50 via-white to-sky-blue-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Hero Section -->
            <div class="text-center mb-16">
                <div class="text-6xl mb-6">✨</div>
                <h1 class="text-5xl md:text-6xl font-bold mb-6 bg-gradient-to-r from-cute-pink-600 to-sky-blue-600 bg-clip-text text-transparent">
                    About Our <span class="text-cute-pink-600">Cute Store</span>
                </h1>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    Bringing joy, warmth, and cuteness to your everyday life with carefully curated products
                </p>
            </div>

            <!-- Main Content -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 mb-16">
                <div class="bg-white rounded-3xl p-8 shadow-lg">
                    <h2 class="text-3xl font-bold text-gray-800 mb-4">Our Story</h2>
                    <p class="text-gray-600 mb-4 leading-relaxed">
                        Welcome to our cute store! We believe that life is better with a little bit of cuteness. 
                        Our mission is to bring smiles to faces and warmth to hearts through our carefully selected 
                        collection of aromatic candles, adorable plush toys, and delightful accessories.
                    </p>
                    <p class="text-gray-600 leading-relaxed">
                        Every product in our store is chosen with love and care, ensuring that you receive only 
                        the highest quality items that will bring joy to your space and make perfect gifts for 
                        your loved ones.
                    </p>
                </div>

                <div class="bg-gradient-to-br from-cute-pink-100 to-sky-blue-100 rounded-3xl p-8 flex items-center justify-center">
                    <div class="text-center">
                        <div class="text-8xl mb-4">🛍️</div>
                        <p class="text-2xl font-bold text-gray-800">Quality & Cuteness</p>
                        <p class="text-gray-600 mt-2">Since Day One</p>
                    </div>
                </div>
            </div>

            <!-- Why Choose Us -->
            <div class="mb-16">
                <h2 class="text-4xl font-bold text-center text-gray-800 mb-12">
                    Why Choose <span class="bg-gradient-to-r from-cute-pink-600 to-sky-blue-600 bg-clip-text text-transparent">Us</span>
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="bg-white rounded-2xl p-6 shadow-lg text-center hover:shadow-xl transition-shadow">
                        <div class="text-5xl mb-4">💝</div>
                        <h3 class="text-xl font-bold text-gray-800 mb-2">Curated Collection</h3>
                        <p class="text-gray-600">Every item is handpicked for quality and cuteness</p>
                    </div>
                    <div class="bg-white rounded-2xl p-6 shadow-lg text-center hover:shadow-xl transition-shadow">
                        <div class="text-5xl mb-4">🚚</div>
                        <h3 class="text-xl font-bold text-gray-800 mb-2">Fast Delivery</h3>
                        <p class="text-gray-600">Quick and secure shipping to your doorstep</p>
                    </div>
                    <div class="bg-white rounded-2xl p-6 shadow-lg text-center hover:shadow-xl transition-shadow">
                        <div class="text-5xl mb-4">❤️</div>
                        <h3 class="text-xl font-bold text-gray-800 mb-2">Made with Love</h3>
                        <p class="text-gray-600">Every purchase supports our mission to spread joy</p>
                    </div>
                </div>
            </div>

            <!-- CTA Section -->
            <div class="bg-gradient-to-r from-cute-pink-500 to-sky-blue-500 rounded-3xl p-12 text-center text-white">
                <h2 class="text-4xl font-bold mb-4">Ready to Start Shopping?</h2>
                <p class="text-xl mb-8 opacity-90">Discover our adorable collection today</p>
                <a href="{{ route('shop.index') }}" class="inline-block bg-white text-cute-pink-600 px-10 py-4 rounded-full font-semibold text-lg hover:bg-cute-pink-50 transition-all duration-300 transform hover:scale-105 shadow-lg">
                    Explore Our Store →
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
