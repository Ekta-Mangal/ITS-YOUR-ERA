<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Shop') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
                <!-- Sidebar -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-2xl p-6 shadow-lg">
                        <h3 class="font-bold text-lg mb-4">Categories</h3>
                        <ul class="space-y-2">
                            <li><a href="{{ route('shop.index') }}" class="text-gray-600 hover:text-cute-pink-600">All</a></li>
                            @foreach($categories as $category)
                                <li><a href="{{ route('shop.category', $category->slug) }}" class="text-gray-600 hover:text-cute-pink-600">{{ $category->name }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                </div>

                <!-- Products -->
                <div class="lg:col-span-3">
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                        @forelse($products as $product)
                            <x-product-card :product="$product" />
                        @empty
                            <div class="col-span-full text-center py-12">
                                <p class="text-gray-500 text-lg">No products found.</p>
                            </div>
                        @endforelse
                    </div>

                    <div class="mt-8">
                        {{ $products->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
