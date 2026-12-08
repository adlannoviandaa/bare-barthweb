<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $products = Product::take(3)->get();
        return view('home', compact('products'));
    }

    public function shop()
    {
        $products = Product::all();
        return view('shop', compact('products'));
    }

    // Method untuk halaman detail produk
    public function productDetail($id)
    {
        $product = Product::findOrFail($id);
        $reviews = Review::with('user')->where('product_id', $id)->latest()->get();
        $avgRating = $reviews->avg('rating');

        return view('product-detail', compact('product', 'reviews', 'avgRating'));
    }
}
