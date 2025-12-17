<x-app-layout>
    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8 text-center">
            <div class="bg-white rounded-2xl shadow-lg p-12">
                <div class="text-6xl mb-4">✅</div>
                <h1 class="text-3xl font-bold text-gray-800 mb-4">Order Placed Successfully!</h1>
                <p class="text-gray-600 mb-6">Thank you for your purchase. We'll send you an email confirmation shortly.</p>
                <a href="{{ route('account.orders.index') }}" class="inline-block bg-cute-pink-500 text-white px-8 py-3 rounded-full hover:bg-cute-pink-600 transition mr-4">
                    View Orders
                </a>
                <a href="{{ route('shop.index') }}" class="inline-block bg-sky-blue-500 text-white px-8 py-3 rounded-full hover:bg-sky-blue-600 transition">
                    Continue Shopping
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
