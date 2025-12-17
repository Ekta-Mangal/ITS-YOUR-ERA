<?php

namespace App\Http\Controllers\Webhook;

use App\Http\Controllers\Controller;
use App\Services\PaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class StripeWebhookController extends Controller
{
    public function handle(Request $request)
    {
        $payload = $request->all();
        $signature = $request->header('Stripe-Signature');

        // In production, verify webhook signature here
        // For now, we'll process the webhook

        $paymentService = new PaymentService();
        $paymentService->handleWebhook($payload);

        return response()->json(['received' => true]);
    }
}
