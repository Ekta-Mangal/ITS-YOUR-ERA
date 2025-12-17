<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use Stripe\StripeClient;
use Stripe\Exception\ApiErrorException;

class PaymentService
{
    protected StripeClient $stripe;

    public function __construct()
    {
        $this->stripe = new StripeClient(config('payment.stripe.secret'));
    }

    public function createPaymentIntent(Order $order): array
    {
        try {
            $intent = $this->stripe->paymentIntents->create([
                'amount' => (int) ($order->final_total * 100), // Convert to cents
                'currency' => 'inr',
                'metadata' => [
                    'order_id' => $order->id,
                ],
            ]);

            Payment::create([
                'order_id' => $order->id,
                'provider' => 'stripe',
                'provider_payment_id' => $intent->id,
                'amount' => $order->final_total,
                'currency' => 'INR',
                'status' => 'pending',
                'raw_payload' => $intent->toArray(),
            ]);

            return [
                'success' => true,
                'client_secret' => $intent->client_secret,
                'payment_intent_id' => $intent->id,
            ];
        } catch (ApiErrorException $e) {
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    public function handleWebhook(array $payload): bool
    {
        $event = $payload['type'] ?? null;
        $data = $payload['data']['object'] ?? [];

        if ($event === 'payment_intent.succeeded') {
            $paymentIntentId = $data['id'] ?? null;

            if ($paymentIntentId) {
                $payment = Payment::where('provider_payment_id', $paymentIntentId)->first();

                if ($payment) {
                    $payment->status = 'succeeded';
                    $payment->raw_payload = $data;
                    $payment->save();

                    $order = $payment->order;
                    $order->payment_status = 'paid';
                    $order->save();

                    return true;
                }
            }
        } elseif ($event === 'payment_intent.payment_failed') {
            $paymentIntentId = $data['id'] ?? null;

            if ($paymentIntentId) {
                $payment = Payment::where('provider_payment_id', $paymentIntentId)->first();

                if ($payment) {
                    $payment->status = 'failed';
                    $payment->raw_payload = $data;
                    $payment->save();

                    $order = $payment->order;
                    $order->payment_status = 'failed';
                    $order->save();

                    return true;
                }
            }
        }

        return false;
    }
}
