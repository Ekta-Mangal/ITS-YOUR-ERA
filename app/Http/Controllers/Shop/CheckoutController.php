<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Address;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Services\PaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    public function show(Request $request)
    {
        $cart = $this->getUserCart($request);

        if (! $cart || $cart->items()->count() === 0) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $cart->load('items.product');

        // Filter out items with deleted products
        $validItems = $cart->items->filter(function (CartItem $item) {
            return $item->product !== null;
        });

        if ($validItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart contains invalid items. Please update your cart.');
        }

        $subtotal = $validItems->sum(function (CartItem $item) {
            return $item->unit_price * $item->quantity;
        });

        $shipping = 99; // flat rate for now
        $total = $subtotal + $shipping;

        $addresses = Address::where('user_id', Auth::id())->get();

        return view('shop.checkout', compact('cart', 'subtotal', 'shipping', 'total', 'addresses'));
    }

    public function placeOrder(Request $request)
    {
        $cart = $this->getUserCart($request);

        if (! $cart || $cart->items()->count() === 0) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['required', 'string', 'max:20'],
            'address' => ['required', 'string'],
            'city' => ['required', 'string', 'max:100'],
            'state' => ['nullable', 'string', 'max:100'],
            'pincode' => ['required', 'string', 'max:10'],
            'payment_method' => ['required', 'in:cod,online'],
        ]);

        $cart->load('items.product');

        $subtotal = $cart->items->sum(function (CartItem $item) {
            return $item->unit_price * $item->quantity;
        });

        $shipping = 99;
        $discount = 0;
        $codFee = $data['payment_method'] === 'cod' ? 50 : 0;
        $onlineDiscount = $data['payment_method'] === 'online' ? 0 : 0;
        $finalTotal = $subtotal + $shipping + $codFee - $discount - $onlineDiscount;

        $order = Order::create([
            'user_id' => Auth::id(),
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'address' => $data['address'],
            'city' => $data['city'],
            'state' => $data['state'],
            'pincode' => $data['pincode'],
            'payment_method' => $data['payment_method'],
            'subtotal' => $subtotal,
            'shipping' => $shipping,
            'discount' => $discount,
            'cod_fee' => $codFee,
            'online_discount' => $onlineDiscount,
            'final_total' => $finalTotal,
            'status' => 'pending',
            'payment_status' => 'pending',
            'placed_at' => now(),
        ]);

        foreach ($validItems as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item->product_id,
                'product_name' => $item->product->name,
                'price' => $item->unit_price,
                'quantity' => $item->quantity,
                'images' => $item->product->images->pluck('image_path')->toArray(),
            ]);
        }

        // For now, mark COD orders as paid on delivery & online as pending
        if ($order->payment_method === 'cod') {
            $order->payment_status = 'pending'; // will be updated by admin after delivery
            $order->save();
        }

        // Clear cart
        $cart->items()->delete();
        $cart->status = 'converted';
        $cart->save();

        // TODO: when integrating Stripe, redirect to payment here for online method

        return redirect()->route('checkout.success')->with('success', 'Order placed successfully!');
    }

    public function success()
    {
        return view('shop.checkout-success');
    }

    public function payment(Request $request, Order $order)
    {
        abort_unless($order->user_id === Auth::id(), 403);
        abort_unless($order->payment_method === 'online', 400);

        $clientSecret = $request->session()->get('client_secret');

        return view('shop.payment', compact('order', 'clientSecret'));
    }

    public function cancel()
    {
        return redirect()->route('cart.index')->with('error', 'Payment was cancelled.');
    }

    protected function getUserCart(Request $request): ?Cart
    {
        if (! Auth::check()) {
            return null;
        }

        return Cart::where('user_id', Auth::id())
            ->where('status', 'active')
            ->with('items')
            ->first();
    }
}

