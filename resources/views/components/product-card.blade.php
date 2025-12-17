@props(['product'])

<div class="bg-white rounded-2xl shadow-lg hover:shadow-xl transition overflow-hidden group">
    <div class="aspect-square bg-gradient-to-br from-cute-pink-100 to-sky-blue-100 flex items-center justify-center">
        @if($product->thumbnail_path)
            <img src="{{ asset('storage/' . $product->thumbnail_path) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
        @else
            <div class="text-6xl">🛍️</div>
        @endif
    </div>
    <div class="p-4">
        <h3 class="font-semibold text-gray-800 mb-1 group-hover:text-cute-pink-600 transition">
            <a href="{{ route('shop.product.show', $product->slug) }}">{{ $product->name }}</a>
        </h3>
        @if($product->category)
            <p class="text-sm text-gray-500 mb-2">{{ $product->category->name }}</p>
        @endif
        <div class="flex items-center justify-between">
            <span class="text-xl font-bold text-cute-pink-600">₹{{ number_format($product->price, 2) }}</span>
            @if($product->stock > 0)
                <form action="{{ route('cart.add') }}" method="POST" class="inline">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <button type="submit" class="bg-sky-blue-500 text-white px-4 py-2 rounded-full hover:bg-sky-blue-600 transition text-sm">
                        Add to Cart
                    </button>
                </form>
            @else
                <span class="text-gray-400 text-sm">Out of Stock</span>
            @endif
        </div>
    </div>
</div>
