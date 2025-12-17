<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Checkout') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <form action="{{ route('checkout.place') }}" method="POST" class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                @csrf
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-2xl shadow-lg p-6 mb-6">
                        <h2 class="text-2xl font-bold mb-4">Shipping Information</h2>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium mb-1">Name</label>
                                <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}" required class="w-full px-4 py-2 border rounded-lg">
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-1">Email</label>
                                <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}" required class="w-full px-4 py-2 border rounded-lg">
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-1">Phone</label>
                                <input type="text" name="phone" value="{{ old('phone') }}" required class="w-full px-4 py-2 border rounded-lg">
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-1">Address</label>
                                <textarea name="address" required class="w-full px-4 py-2 border rounded-lg">{{ old('address') }}</textarea>
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium mb-1">City</label>
                                    <input type="text" name="city" value="{{ old('city') }}" required class="w-full px-4 py-2 border rounded-lg">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium mb-1">State</label>
                                    <input type="text" name="state" value="{{ old('state') }}" class="w-full px-4 py-2 border rounded-lg">
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-1">Pincode</label>
                                <input type="text" name="pincode" value="{{ old('pincode') }}" required class="w-full px-4 py-2 border rounded-lg">
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl shadow-lg p-6">
                        <h2 class="text-2xl font-bold mb-4">Payment Method</h2>
                        <div class="space-y-2">
                            <label class="flex items-center p-4 border rounded-lg cursor-pointer hover:bg-gray-50">
                                <input type="radio" name="payment_method" value="cod" checked class="mr-3">
                                <span>Cash on Delivery</span>
                            </label>
                            <label class="flex items-center p-4 border rounded-lg cursor-pointer hover:bg-gray-50">
                                <input type="radio" name="payment_method" value="online" class="mr-3">
                                <span>Online Payment (Stripe)</span>
                            </label>
                        </div>
                    </div>
                </div>

                <div>
                    <div class="bg-white rounded-2xl shadow-lg p-6 sticky top-4">
                        <h2 class="text-2xl font-bold mb-4">Order Summary</h2>
                        <div class="space-y-2 mb-4">
                            <div class="flex justify-between">
                                <span>Subtotal:</span>
                                <span>₹{{ number_format($subtotal, 2) }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Shipping:</span>
                                <span>₹{{ number_format($shipping, 2) }}</span>
                            </div>
                            <div class="flex justify-between font-bold text-lg pt-4 border-t">
                                <span>Total:</span>
                                <span class="text-cute-pink-600">₹{{ number_format($total, 2) }}</span>
                            </div>
                        </div>
                        <button type="submit" class="w-full bg-cute-pink-500 text-white py-3 rounded-full hover:bg-cute-pink-600 transition font-semibold">
                            Place Order
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
