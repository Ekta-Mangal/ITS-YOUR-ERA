<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\WishlistItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    public function index()
    {
        $items = WishlistItem::with('product')
            ->where('user_id', Auth::id())
            ->get()
            ->filter(function ($item) {
                return $item->product !== null;
            });

        return view('shop.wishlist', compact('items'));
    }

    public function toggle(Request $request)
    {
        $data = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
        ]);

        $product = Product::active()->findOrFail($data['product_id']);

        $existing = WishlistItem::where('user_id', Auth::id())
            ->where('product_id', $product->id)
            ->first();

        if ($existing) {
            $existing->delete();
            $message = 'Removed from wishlist.';
        } else {
            WishlistItem::create([
                'user_id' => Auth::id(),
                'product_id' => $product->id,
            ]);
            $message = 'Added to wishlist!';
        }

        return back()->with('success', $message);
    }
}

