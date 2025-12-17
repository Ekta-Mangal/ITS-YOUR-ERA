<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            <a href="{{ route('shop.index') }}" class="hover:text-cute-pink-600">Shop</a> / {{ $product->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Image -->
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                    <div class="aspect-square bg-gradient-to-br from-cute-pink-100 to-sky-blue-100 flex items-center justify-center">
                        @if($product->thumbnail_path)
                            <img src="{{ asset('storage/' . $product->thumbnail_path) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                        @else
                            <div class="text-9xl">🛍️</div>
                        @endif
                    </div>
                </div>

                <!-- Details -->
                <div>
                    <h1 class="text-4xl font-bold text-gray-800 mb-4">{{ $product->name }}</h1>
                    @if($product->category)
                        <p class="text-sky-blue-600 mb-4">{{ $product->category->name }}</p>
                    @endif
                    <p class="text-3xl font-bold text-cute-pink-600 mb-6">₹{{ number_format($product->price, 2) }}</p>
                    @if($product->description)
                        <p class="text-gray-600 mb-6">{{ $product->description }}</p>
                    @endif

                    @if($product->stock > 0)
                        <form action="{{ route('cart.add') }}" method="POST" class="mb-4">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <div class="flex gap-4 items-center">
                                <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}" class="w-20 px-3 py-2 border rounded-lg">
                                <button type="submit" class="bg-cute-pink-500 text-white px-8 py-3 rounded-full hover:bg-cute-pink-600 transition font-semibold">
                                    Add to Cart
                                </button>
                            </div>
                        </form>
                        @auth
                            <form action="{{ route('wishlist.toggle') }}" method="POST" class="inline">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                <button type="submit" class="text-gray-600 hover:text-cute-pink-600">
                                    ❤️ Add to Wishlist
                                </button>
                            </form>
                        @endauth
                    @else
                        <p class="text-gray-400 font-semibold">Out of Stock</p>
                    @endif
                </div>
            </div>

            <!-- Related Products -->
            @if($related->count() > 0)
            <div class="mt-12">
                <h2 class="text-2xl font-bold mb-6">You might also like</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($related as $relatedProduct)
                        <x-product-card :product="$relatedProduct" />
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>
</x-app-layout>
