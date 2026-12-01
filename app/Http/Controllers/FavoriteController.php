<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    public function index(Request $request)
    {
        $products = $request->user()
            ->favorites()
            ->with('category')
            ->latest('favorites.created_at')
            ->get();

        return view('favorites', compact('products'));
    }

    public function toggle(Request $request, Product $product): RedirectResponse
    {
        $result = $request->user()->favorites()->toggle($product->id);

        $message = count($result['attached']) > 0
            ? '"'.$product->title.'" ditambahkan ke favorit.'
            : '"'.$product->title.'" dihapus dari favorit.';

        return back()->with('success', $message);
    }
}
