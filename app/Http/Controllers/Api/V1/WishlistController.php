<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Wishlist;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WishlistController extends BaseApiController
{
    public function index(Request $request): JsonResponse
    {
        $wishlists = Wishlist::where('user_id', $request->user()->id)
            ->with(['product.brand', 'product.category', 'product.primaryImage', 'product.variants'])
            ->get();

        $products = $wishlists->pluck('product')->filter()->values();

        return $this->successResponse([
            'items' => $products,
            'count' => $products->count(),
        ]);
    }

    public function toggle(Request $request): JsonResponse
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
        ]);

        $userId = $request->user()->id;
        $productId = $request->product_id;

        $wishlist = Wishlist::where('user_id', $userId)
            ->where('product_id', $productId)
            ->first();

        if ($wishlist) {
            $wishlist->delete();
            $inWishlist = false;
            $message = 'Product removed from wishlist';
        } else {
            Wishlist::create([
                'user_id' => $userId,
                'product_id' => $productId,
            ]);
            $inWishlist = true;
            $message = 'Product added to wishlist';
        }

        $count = Wishlist::where('user_id', $userId)->count();

        return $this->successResponse([
            'in_wishlist' => $inWishlist,
            'count' => $count,
        ], $message);
    }

    public function remove(Request $request, int $productId): JsonResponse
    {
        Wishlist::where('user_id', $request->user()->id)
            ->where('product_id', $productId)
            ->delete();

        return $this->index($request);
    }
}
