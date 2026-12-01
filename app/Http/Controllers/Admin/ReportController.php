<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;

class ReportController extends Controller
{
    public function __invoke()
    {
        $stats = [
            'produk' => Product::count(),
            'kategori' => Category::count(),
            'pengguna' => User::count(),
            'terbaru' => Product::latest()->value('title') ?? '-',
        ];

        $categories = Category::withCount('products')->orderByDesc('products_count')->orderBy('name')->get();
        $max = max(1, (int) $categories->max('products_count'));
        $products = Product::with('category')->latest()->get();

        return view('admin.report', compact('stats', 'categories', 'max', 'products'));
    }
}
