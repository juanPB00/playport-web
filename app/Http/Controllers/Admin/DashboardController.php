<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $stats = [
            'produk' => Product::count(),
            'rilis' => Product::where('status', Product::STATUS_RILIS)->count(),
            'segera' => Product::where('status', Product::STATUS_SEGERA)->count(),
            'kategori' => Category::count(),
            'pengguna' => User::count(),
        ];

        $recent = Product::with('category')->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recent'));
    }
}
