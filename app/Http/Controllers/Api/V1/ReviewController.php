<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Product;
use App\Models\ProductReview;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReviewController extends BaseApiController
{
    public function index(int $productId): JsonResponse
    {
        $reviews = ProductReview::where('product_id', $productId)
            ->where('status', 'approved')
            ->with('user:id,name,avatar')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return $this->successResponse($reviews);
    }

    public function store(Request $request, int $productId): JsonResponse
    {
        $product = Product::findOrFail($productId);

        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'title' => 'nullable|string|max:255',
            'comment' => 'required|string|min:5|max:1000',
        ]);

        $userId = $request->user()->id;

        $review = ProductReview::updateOrCreate(
            ['product_id' => $product->id, 'user_id' => $userId],
            [
                'rating' => $request->rating,
                'title' => $request->title,
                'comment' => $request->comment,
                'status' => 'approved',
            ]
        );

        // Recalculate product rating
        $avg = ProductReview::where('product_id', $product->id)->where('status', 'approved')->avg('rating') ?: 5.0;
        $count = ProductReview::where('product_id', $product->id)->where('status', 'approved')->count();

        $product->update([
            'rating' => round($avg, 2),
            'reviews_count' => $count,
        ]);

        return $this->successResponse($review->load('user:id,name,avatar'), 'Review submitted successfully!', 201);
    }
}
