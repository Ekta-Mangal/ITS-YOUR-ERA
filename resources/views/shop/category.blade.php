<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            <a href="{{ route('shop.index') }}" class="hover:text-cute-pink-600">Shop</a> / {{ $category->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-6">
                <h1 class="text-3xl font-bold text-gray-800 mb-2">{{ $category->name }}</h1>
                @if($category->description)
                    <p class="text-gray-600">{{ $category->description }}</p>
                @endif
            </div>

            @if($products->count() > 0)
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($products as $product)
                        <x-product-card :product="$product" />
                    @endforeach
                </div>
                <div class="mt-8">
                    {{ $products->links() }}
                </div>
            @else
                <div class="bg-white rounded-2xl shadow-lg p-12 text-center">
                    <p class="text-gray-500 text-lg">No products in this category yet.</p>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
