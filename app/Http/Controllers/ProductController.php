<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // Menampilkan halaman detail produk
    public function show($id)
    {
        $product = Product::findOrFail($id);
        $reviews = Review::with('user')->where('product_id', $id)->latest()->get();
        $avgRating = $reviews->avg('rating');

        return view('product-detail', compact('product', 'reviews', 'avgRating'));
    }
}
