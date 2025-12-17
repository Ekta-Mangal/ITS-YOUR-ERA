<?php

namespace App\Http\Controllers\Visitors;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Exception;

class WelcomeController extends Controller
{
    public function index()
    {
        try {
            $featuredProducts = Product::active()->featured()->inStock()->with('category')->take(8)->get();
            $categories = Category::active()->get();
           
            return view('welcome', compact('featuredProducts', 'categories'));
        } catch (Exception $e) {
            return back()->with('error', 'Something went wrong');
        }
    }
}
