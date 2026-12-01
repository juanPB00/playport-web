<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        // Gim rilis ditampilkan lebih dulu, lalu yang "segera hadir".
        $products = Product::with('category')
            ->orderByRaw("CASE WHEN status = 'rilis' THEN 0 ELSE 1 END")
            ->latest()
            ->take(3)
            ->get();

        $hero = Product::where('status', Product::STATUS_RILIS)->latest()->first();
        $categories = Category::withCount('products')->orderBy('name')->get();

        return view('home', compact('products', 'hero', 'categories'));
    }
}
