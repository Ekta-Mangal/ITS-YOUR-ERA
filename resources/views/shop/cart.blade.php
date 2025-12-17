<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Shopping Cart') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            @if($cart->items->count() > 0)
                <div class="bg-white rounded-2xl shadow-lg p-6 mb-6">
                    <h2 class="text-2xl font-bold mb-4">Cart Items</h2>
                    <form action="{{ route('cart.update') }}" method="POST">
                        @csrf
                        <div class="space-y-4">
                            @foreach($cart->items as $item)
                                @if($item->product)
                                <div class="flex items-center gap-4 border-b pb-4">
                                    <div class="w-20 h-20 bg-gradient-to-br from-cute-pink-100 to-sky-blue-100 rounded-lg flex items-center justify-center">
                                        @if($item->product->thumbnail_path)
                                            <img src="{{ asset('storage/' . $item->product->thumbnail_path) }}" alt="{{ $item->product->name }}" class="w-full h-full object-cover rounded-lg">
                                        @else
                                            <span class="text-2xl">🛍️</span>
                                        @endif
                                    </div>
                                    <div class="flex-1">
                                        <h3 class="font-semibold">{{ $item->product->name }}</h3>
                                        <p class="text-gray-600">₹{{ number_format($item->unit_price, 2) }}</p>
                                    </div>
                                    <input type="hidden" name="items[{{ $loop->index }}][id]" value="{{ $item->id }}">
                                    <input type="number" name="items[{{ $loop->index }}][quantity]" value="{{ $item->quantity }}" min="1" class="w-20 px-2 py-1 border rounded">
                                    <p class="font-semibold w-24 text-right">₹{{ number_format($item->unit_price * $item->quantity, 2) }}</p>
                                    <form action="{{ route('cart.remove') }}" method="POST" class="inline">
                                        @csrf
                                        <input type="hidden" name="id" value="{{ $item->id }}">
                                        <button type="submit" class="text-red-500 hover:text-red-700">🗑️</button>
                                    </form>
                                </div>
                                @else
                                <div class="flex items-center gap-4 border-b pb-4">
                                    <div class="flex-1">
                                        <h3 class="font-semibold text-gray-400">Product no longer available</h3>
                                    </div>
                                    <form action="{{ route('cart.remove') }}" method="POST" class="inline">
                                        @csrf
                                        <input type="hidden" name="id" value="{{ $item->id }}">
                                        <button type="submit" class="text-red-500 hover:text-red-700">🗑️ Remove</button>
                                    </form>
                                </div>
                                @endif
                            @endforeach
                        </div>
                        <div class="mt-4 flex justify-end">
                            <button type="submit" class="bg-sky-blue-500 text-white px-6 py-2 rounded-full hover:bg-sky-blue-600">Update Cart</button>
                        </div>
                    </form>
                </div>

                <div class="bg-white rounded-2xl shadow-lg p-6">
                    <h2 class="text-2xl font-bold mb-4">Order Summary</h2>
                    <div class="space-y-2 mb-4">
                        <div class="flex justify-between">
                            <span>Subtotal:</span>
                            <span>₹{{ number_format($subtotal, 2) }}</span>
                        </div>
                        <div class="flex justify-between font-bold text-lg pt-4 border-t">
                            <span>Total:</span>
                            <span class="text-cute-pink-600">₹{{ number_format($subtotal, 2) }}</span>
                        </div>
                    </div>
                    <a href="{{ route('checkout.show') }}" class="block w-full bg-cute-pink-500 text-white text-center py-3 rounded-full hover:bg-cute-pink-600 transition font-semibold">
                        Proceed to Checkout
                    </a>
                </div>
            @else
                <div class="bg-white rounded-2xl shadow-lg p-12 text-center">
                    <div class="text-6xl mb-4">🛒</div>
                    <h2 class="text-2xl font-bold mb-2">Your cart is empty</h2>
                    <a href="{{ route('shop.index') }}" class="inline-block bg-cute-pink-500 text-white px-8 py-3 rounded-full hover:bg-cute-pink-600 transition mt-4">
                        Continue Shopping
                    </a>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
