<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\BaseApiController;
use App\Models\Inventory;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminProductController extends BaseApiController
{
    public function index(Request $request): JsonResponse
    {
        $query = Product::with(['brand', 'category', 'primaryImage', 'variants']);

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                  ->orWhere('sku', 'like', "%{$s}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status === '1' || $request->status === 'true');
        }

        $products = $query->orderBy('created_at', 'desc')->paginate(15);

        return $this->successResponse($products);
    }

    public function show(int $id): JsonResponse
    {
        $product = Product::with(['brand', 'category', 'images', 'variants', 'attributes', 'inventory'])->findOrFail($id);
        return $this->successResponse($product);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'nullable|string|unique:products,sku',
            'brand_id' => 'nullable|exists:brands,id',
            'category_id' => 'nullable|exists:categories,id',
            'sub_category_id' => 'nullable|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'discount_type' => 'nullable|in:percent,flat',
            'discount' => 'nullable|numeric|min:0',
            'unit' => 'nullable|string|max:50',
            'skin_type' => 'nullable|string|max:100',
            'routine_step' => 'nullable|string|max:100',
            'short_description' => 'nullable|string',
            'description' => 'nullable|string',
            'key_benefits' => 'nullable|string',
            'ingredients' => 'nullable|string',
            'how_to_use' => 'nullable|string',
            'stock' => 'nullable|integer|min:0',
            'thumbnail' => 'nullable|string',
            'is_featured' => 'nullable|boolean',
            'is_bestseller' => 'nullable|boolean',
            'is_new_arrival' => 'nullable|boolean',
            'status' => 'nullable|boolean',
        ]);

        $validated['slug'] = Str::slug($validated['name']) . '-' . Str::random(4);
        if (empty($validated['sku'])) {
            $validated['sku'] = 'SC-' . strtoupper(Str::random(6));
        }

        $product = Product::create($validated);

        // If thumbnail provided, create primary product image
        if (!empty($product->thumbnail)) {
            ProductImage::create([
                'product_id' => $product->id,
                'image' => $product->thumbnail,
                'is_primary' => true,
                'sort_order' => 1,
            ]);
        }

        // Inventory
        Inventory::create([
            'product_id' => $product->id,
            'current_stock' => $product->stock ?? 0,
            'low_stock_threshold' => 10,
        ]);

        return $this->successResponse($product->load(['brand', 'category']), 'Product created successfully', 201);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $product = Product::findOrFail($id);

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'sku' => 'nullable|string|unique:products,sku,' . $product->id,
            'brand_id' => 'nullable|exists:brands,id',
            'category_id' => 'nullable|exists:categories,id',
            'sub_category_id' => 'nullable|exists:categories,id',
            'price' => 'sometimes|required|numeric|min:0',
            'discount_type' => 'nullable|in:percent,flat',
            'discount' => 'nullable|numeric|min:0',
            'unit' => 'nullable|string|max:50',
            'skin_type' => 'nullable|string|max:100',
            'routine_step' => 'nullable|string|max:100',
            'short_description' => 'nullable|string',
            'description' => 'nullable|string',
            'key_benefits' => 'nullable|string',
            'ingredients' => 'nullable|string',
            'how_to_use' => 'nullable|string',
            'stock' => 'nullable|integer|min:0',
            'thumbnail' => 'nullable|string',
            'is_featured' => 'nullable|boolean',
            'is_bestseller' => 'nullable|boolean',
            'is_new_arrival' => 'nullable|boolean',
            'status' => 'nullable|boolean',
        ]);

        $product->update($validated);

        if (isset($validated['stock'])) {
            Inventory::updateOrCreate(
                ['product_id' => $product->id],
                ['current_stock' => $validated['stock']]
            );
        }

        return $this->successResponse($product->load(['brand', 'category']), 'Product updated successfully');
    }

    public function destroy(int $id): JsonResponse
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return $this->successResponse(null, 'Product deleted successfully');
    }

    public function uploadImage(Request $request): JsonResponse
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,webp,svg|max:5120',
        ]);

        $file = $request->file('image');
        $filename = 'prod-' . time() . '-' . Str::random(6) . '.' . $file->getClientOriginalExtension();
        $file->storeAs('product', $filename, 'public');

        $path = '/storage/product/' . $filename;

        return $this->successResponse(['url' => $path], 'Image uploaded successfully');
    }
}
