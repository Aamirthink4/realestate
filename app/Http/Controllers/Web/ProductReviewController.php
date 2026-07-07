<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ProductReview;

class ProductReviewController extends Controller
{
    public function store(Request $request, $productId)
    {
        $request->validate([
            'name'   => 'required|string|max:255',
            'review' => 'required|string',
            'rating' => 'required|integer|min:1|max:5',
        ]);

        $review = ProductReview::create([
            'product_id' => $productId,
            'name'       => $request->name,
            'review'     => $request->review,
            'rating'     => $request->rating,
        ]);

        return response()->json([
            'success' => true,
            'data' => [
                'name'   => $review->name,
                'review' => $review->review,
                'rating' => $review->rating,
                'time'   => $review->created_at->diffForHumans(),
            ]
        ]);
    }
}
