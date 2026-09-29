<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\BaseApiController;
use App\Models\Banner;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminBannerController extends BaseApiController
{
    public function index(): JsonResponse
    {
        $banners = Banner::orderBy('banner_type')->orderBy('sort_order')->get();
        return $this->successResponse($banners);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string',
            'banner_type' => 'required|in:hero,section,topside,footer',
            'image' => 'required|string',
            'url' => 'nullable|string',
            'resource_type' => 'nullable|string',
            'resource_id' => 'nullable|integer',
            'sort_order' => 'nullable|integer',
            'status' => 'nullable|boolean',
        ]);

        $banner = Banner::create($validated);
        return $this->successResponse($banner, 'Banner created successfully', 201);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $banner = Banner::findOrFail($id);

        $validated = $request->validate([
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string',
            'banner_type' => 'sometimes|required|in:hero,section,topside,footer',
            'image' => 'sometimes|required|string',
            'url' => 'nullable|string',
            'resource_type' => 'nullable|string',
            'resource_id' => 'nullable|integer',
            'sort_order' => 'nullable|integer',
            'status' => 'nullable|boolean',
        ]);

        $banner->update($validated);
        return $this->successResponse($banner, 'Banner updated successfully');
    }

    public function destroy(int $id): JsonResponse
    {
        $banner = Banner::findOrFail($id);
        $banner->delete();
        return $this->successResponse(null, 'Banner deleted successfully');
    }
}
