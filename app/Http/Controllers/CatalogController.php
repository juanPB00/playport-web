<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::with('category')
            ->search($request->query('search'))
            ->when($request->filled('category'), fn ($q) => $q->where('category_id', $request->query('category')))
            ->orderByRaw("CASE WHEN status = 'rilis' THEN 0 ELSE 1 END")
            ->latest()
            ->paginate(6)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();

        return view('catalog', compact('products', 'categories'));
    }

    public function show(Request $request, string $slug)
    {
        $product = Product::with(['category', 'user'])
            ->where('slug', $slug)
            ->firstOrFail();

        $others = Product::with('category')
            ->where('id', '!=', $product->id)
            ->latest()
            ->take(3)
            ->get();

        $reviews = $product->reviews()->with('user')->latest()->get();
        $avgRating = $reviews->avg('rating');

        $user = $request->user();
        $isFavorite = $user ? $user->favorites()->where('products.id', $product->id)->exists() : false;
        $myReview = $user ? $reviews->firstWhere('user_id', $user->id) : null;

        return view('detail', compact('product', 'others', 'reviews', 'avgRating', 'isFavorite', 'myReview'));
    }
}
