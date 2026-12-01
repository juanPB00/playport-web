<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request, Product $product): RedirectResponse
    {
        abort_if($request->user()->isAdmin(), 403, 'Admin tidak dapat memberi ulasan.');

        $data = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['nullable', 'string', 'max:500'],
        ], [
            'rating.required' => 'Pilih rating 1 sampai 5.',
            'rating.between' => 'Rating harus 1 sampai 5.',
            'comment.max' => 'Komentar maksimal 500 karakter.',
        ]);

        Review::updateOrCreate(
            ['user_id' => $request->user()->id, 'product_id' => $product->id],
            ['rating' => $data['rating'], 'comment' => $data['comment'] ?? null]
        );

        return back()->with('success', 'Ulasan kamu tersimpan.');
    }

    public function destroy(Request $request, Review $review): RedirectResponse
    {
        $user = $request->user();

        abort_unless($user->isAdmin() || $review->user_id === $user->id, 403);

        $review->delete();

        return back()->with('success', 'Ulasan dihapus.');
    }
}
