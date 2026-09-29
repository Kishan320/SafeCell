<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CategoryController extends BaseApiController
{
    public function index(): JsonResponse
    {
        $categories = Category::where('status', true)
            ->whereNull('parent_id')
            ->with(['children' => function ($q) {
                $q->where('status', true)->withCount('products');
            }])
            ->withCount('products')
            ->orderBy('priority')
            ->get();

        return $this->successResponse($categories);
    }

    public function products(Request $request, string $slug): JsonResponse
    {
        $category = Category::where('status', true)
            ->where(function ($q) use ($slug) {
                $q->where('slug', $slug)->orWhere('id', $slug);
            })
            ->first();

        if (!$category) {
            return $this->errorResponse('Category not found.', 404);
        }

        $perPage = min(50, max(1, (int) $request->input('per_page', 12)));

        $products = Product::where('status', true)
            ->where(function ($q) use ($category) {
                $q->where('category_id', $category->id)
                  ->orWhere('sub_category_id', $category->id);
            })
            ->with(['brand', 'category', 'primaryImage', 'variants'])
            ->paginate($perPage);

        return $this->successResponse([
            'category' => $category,
            'products' => $products,
        ]);
    }
}
