<x-app-layout>
    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-2xl shadow-lg p-8">
                <h1 class="text-2xl font-bold mb-4">Complete Payment</h1>
                <p class="text-gray-600 mb-6">Order Total: ₹{{ number_format($order->final_total, 2) }}</p>
                <div id="stripe-payment-element"></div>
                <button id="submit-payment" class="w-full bg-cute-pink-500 text-white py-3 rounded-full hover:bg-cute-pink-600 transition font-semibold mt-6">
                    Pay Now
                </button>
            </div>
        </div>
    </div>

    @push('scripts')
    <script src="https://js.stripe.com/v3/"></script>
    <script>
        const stripe = Stripe('{{ config("payment.stripe.key") }}');
        const elements = stripe.elements();
        const paymentElement = elements.create('payment');
        paymentElement.mount('#stripe-payment-element');

        document.getElementById('submit-payment').addEventListener('click', async () => {
            const {error} = await stripe.confirmPayment({
                elements,
                clientSecret: '{{ $clientSecret }}',
                confirmParams: {
                    return_url: '{{ route("checkout.success") }}',
                },
            });

            if (error) {
                alert(error.message);
            }
        });
    </script>
    @endpush
</x-app-layout>
