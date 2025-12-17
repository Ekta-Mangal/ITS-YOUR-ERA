<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index(Request $request)
    {
        $cart = $this->getOrCreateCart($request);

        $cart->load('items.product');

        // Filter out items with deleted products and calculate subtotal
        $subtotal = $cart->items->filter(function (CartItem $item) {
            return $item->product !== null;
        })->sum(function (CartItem $item) {
            return $item->unit_price * $item->quantity;
        });

        return view('shop.cart', compact('cart', 'subtotal'));
    }

    public function add(Request $request)
    {
        $data = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'quantity' => ['nullable', 'integer', 'min:1'],
        ]);

        $cart = $this->getOrCreateCart($request);
        $product = Product::active()->inStock()->findOrFail($data['product_id']);

        $qty = $data['quantity'] ?? 1;

        $item = $cart->items()->firstOrNew([
            'product_id' => $product->id,
        ]);

        $item->quantity = ($item->exists ? $item->quantity : 0) + $qty;
        $item->unit_price = $product->price;
        $item->save();

        return redirect()->route('cart.index')
            ->with('success', 'Added to cart!');
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'items' => ['required', 'array'],
            'items.*.id' => ['required', 'exists:cart_items,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
        ]);

        foreach ($data['items'] as $itemData) {
            $item = CartItem::find($itemData['id']);
            if (! $item) {
                continue;
            }
            $item->quantity = $itemData['quantity'];
            $item->save();
        }

        return redirect()->route('cart.index')
            ->with('success', 'Cart updated.');
    }

    public function remove(Request $request)
    {
        $data = $request->validate([
            'id' => ['required', 'exists:cart_items,id'],
        ]);

        CartItem::whereKey($data['id'])->delete();

        return redirect()->route('cart.index')
            ->with('success', 'Item removed from cart.');
    }

    protected function getOrCreateCart(Request $request): Cart
    {
        $sessionId = $request->session()->getId();

        if (Auth::check()) {
            $cart = Cart::firstOrCreate(
                ['user_id' => Auth::id(), 'status' => 'active'],
                ['session_id' => $sessionId]
            );
        } else {
            $cart = Cart::firstOrCreate(
                ['session_id' => $sessionId, 'status' => 'active'],
                ['user_id' => null]
            );
        }

        return $cart;
    }
}

