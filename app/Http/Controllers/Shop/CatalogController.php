<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function home()
    {
        $featuredProducts = Product::active()->featured()->inStock()->with('category')->take(8)->get();
        $categories = Category::active()->get();

        return view('shop.home', compact('featuredProducts', 'categories'));
    }

    public function index(Request $request)
    {
        $query = Product::active()->inStock()->with('category');

        if ($search = $request->get('q')) {
            $query->where('name', 'like', "%{$search}%");
        }

        $products = $query->paginate(12);
        $categories = Category::active()->get();

        return view('shop.index', compact('products', 'categories'));
    }

    public function category(string $slug)
    {
        $category = Category::active()->where('slug', $slug)->firstOrFail();

        $products = $category->products()
            ->active()
            ->inStock()
            ->paginate(12);

        $categories = Category::active()->get();

        return view('shop.category', compact('category', 'products', 'categories'));
    }

    public function show(string $slug)
    {
        $product = Product::active()
            ->where('slug', $slug)
            ->with(['category', 'images'])
            ->firstOrFail();

        $related = Product::active()
            ->inStock()
            ->where('id', '!=', $product->id)
            ->when($product->category_id, function ($query) use ($product) {
                return $query->where('category_id', $product->category_id);
            })
            ->take(4)
            ->get();

        return view('shop.show', compact('product', 'related'));
    }
}

