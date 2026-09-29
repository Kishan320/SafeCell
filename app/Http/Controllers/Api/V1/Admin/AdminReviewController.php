<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\BaseApiController;
use App\Models\Product;
use App\Models\ProductReview;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdminReviewController extends BaseApiController
{
    public function index(Request $request): JsonResponse
    {
        $query = ProductReview::with(['product:id,name,thumbnail', 'user:id,name,email']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $reviews = $query->orderBy('created_at', 'desc')->paginate(15);
        return $this->successResponse($reviews);
    }

    public function updateStatus(Request $request, int $id): JsonResponse
    {
        $review = ProductReview::findOrFail($id);

        $request->validate([
            'status' => 'required|in:pending,approved,rejected',
        ]);

        $review->status = $request->status;
        $review->save();

        // Recalculate product rating
        $product = Product::find($review->product_id);
        if ($product) {
            $avg = ProductReview::where('product_id', $product->id)->where('status', 'approved')->avg('rating') ?: 5.0;
            $count = ProductReview::where('product_id', $product->id)->where('status', 'approved')->count();
            $product->update([
                'rating' => round($avg, 2),
                'reviews_count' => $count,
            ]);
        }

        return $this->successResponse($review, 'Review status updated');
    }

    public function destroy(int $id): JsonResponse
    {
        $review = ProductReview::findOrFail($id);
        $productId = $review->product_id;
        $review->delete();

        $product = Product::find($productId);
        if ($product) {
            $avg = ProductReview::where('product_id', $product->id)->where('status', 'approved')->avg('rating') ?: 5.0;
            $count = ProductReview::where('product_id', $product->id)->where('status', 'approved')->count();
            $product->update([
                'rating' => round($avg, 2),
                'reviews_count' => $count,
            ]);
        }

        return $this->successResponse(null, 'Review deleted successfully');
    }
}
