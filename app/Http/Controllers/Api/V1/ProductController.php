<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductController extends BaseApiController
{
    public function index(Request $request): JsonResponse
    {
        $query = Product::where('status', true)
            ->with(['brand', 'category', 'images', 'primaryImage', 'variants']);

        // Search
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('short_description', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        // Category Filter
        if ($request->filled('category')) {
            $cat = $request->input('category');
            $query->whereHas('category', function ($q) use ($cat) {
                $q->where('slug', $cat)->orWhere('id', $cat);
            });
        }

        // Brand Filter
        if ($request->filled('brand')) {
            $brand = $request->input('brand');
            $query->whereHas('brand', function ($q) use ($brand) {
                $q->where('slug', $brand)->orWhere('id', $brand);
            });
        }

        // Skin Type
        if ($request->filled('skin_type')) {
            $query->where('skin_type', 'like', "%{$request->skin_type}%");
        }

        // Routine Step
        if ($request->filled('routine_step')) {
            $query->where('routine_step', $request->routine_step);
        }

        // Price Filter
        if ($request->filled('min_price')) {
            $query->where('price', '>=', (float) $request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('price', '<=', (float) $request->max_price);
        }

        // Sorting
        $sort = $request->input('sort', 'newest');
        switch ($sort) {
            case 'price_low':
            case 'price_asc':
                $query->orderBy('price', 'asc');
                break;
            case 'price_high':
            case 'price_desc':
                $query->orderBy('price', 'desc');
                break;
            case 'rating':
                $query->orderBy('rating', 'desc');
                break;
            case 'popular':
            case 'bestseller':
                $query->orderBy('reviews_count', 'desc');
                break;
            case 'newest':
            default:
                $query->orderBy('created_at', 'desc');
                break;
        }

        $perPage = min(50, max(1, (int) $request->input('per_page', 12)));
        $products = $query->paginate($perPage);

        return $this->successResponse($products);
    }

    public function show(string $slug): JsonResponse
    {
        $product = Product::where('status', true)
            ->where(function ($q) use ($slug) {
                $q->where('slug', $slug)->orWhere('id', $slug);
            })
            ->with([
                'brand',
                'category',
                'subCategory',
                'images',
                'variants',
                'attributes',
                'reviews.user',
            ])
            ->first();

        if (!$product) {
            return $this->errorResponse('Product not found.', 404);
        }

        // Related products in same category
        $related = Product::where('status', true)
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->with(['brand', 'category', 'primaryImage'])
            ->limit(4)
            ->get();

        return $this->successResponse([
            'product' => $product,
            'related' => $related,
        ]);
    }

    public function featured(): JsonResponse
    {
        $products = Product::where('status', true)
            ->where('is_featured', true)
            ->with(['brand', 'category', 'primaryImage', 'variants'])
            ->limit(8)
            ->get();

        return $this->successResponse($products);
    }

    public function bestSellers(): JsonResponse
    {
        $products = Product::where('status', true)
            ->where('is_bestseller', true)
            ->with(['brand', 'category', 'primaryImage', 'variants'])
            ->limit(8)
            ->get();

        return $this->successResponse($products);
    }

    public function newArrivals(): JsonResponse
    {
        $products = Product::where('status', true)
            ->where('is_new_arrival', true)
            ->with(['brand', 'category', 'primaryImage', 'variants'])
            ->limit(8)
            ->get();

        return $this->successResponse($products);
    }
}
