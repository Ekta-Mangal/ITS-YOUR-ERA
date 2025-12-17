<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            <a href="{{ route('account.orders.index') }}" class="hover:text-cute-pink-600">My Orders</a> / Order #{{ $order->id }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-2xl shadow-lg p-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                    <div>
                        <h3 class="font-bold text-lg mb-2">Shipping Address</h3>
                        <p>{{ $order->name }}</p>
                        <p>{{ $order->address }}</p>
                        <p>{{ $order->city }}, {{ $order->state }} - {{ $order->pincode }}</p>
                        <p>{{ $order->phone }}</p>
                    </div>
                    <div>
                        <h3 class="font-bold text-lg mb-2">Order Summary</h3>
                        <div class="space-y-1">
                            <div class="flex justify-between"><span>Subtotal:</span><span>₹{{ number_format($order->subtotal, 2) }}</span></div>
                            <div class="flex justify-between"><span>Shipping:</span><span>₹{{ number_format($order->shipping, 2) }}</span></div>
                            <div class="flex justify-between"><span>COD Fee:</span><span>₹{{ number_format($order->cod_fee, 2) }}</span></div>
                            <div class="flex justify-between font-bold text-lg pt-2 border-t"><span>Total:</span><span class="text-cute-pink-600">₹{{ number_format($order->final_total, 2) }}</span></div>
                        </div>
                        <p class="mt-4"><strong>Status:</strong> {{ ucfirst($order->status) }}</p>
                        <p><strong>Payment:</strong> {{ ucfirst($order->payment_status) }} ({{ strtoupper($order->payment_method) }})</p>
                    </div>
                </div>

                <h3 class="font-bold text-lg mb-4">Items</h3>
                <div class="space-y-4">
                    @foreach($order->items as $item)
                        <div class="flex items-center gap-4 border-b pb-4">
                            <div class="w-20 h-20 bg-gradient-to-br from-cute-pink-100 to-sky-blue-100 rounded-lg flex items-center justify-center">
                                <span class="text-2xl">🛍️</span>
                            </div>
                            <div class="flex-1">
                                <h4 class="font-semibold">{{ $item->product_name }}</h4>
                                <p class="text-sm text-gray-600">Qty: {{ $item->quantity }} × ₹{{ number_format($item->price, 2) }}</p>
                            </div>
                            <p class="font-semibold">₹{{ number_format($item->price * $item->quantity, 2) }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
