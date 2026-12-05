<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\BaseApiController;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminUploadController extends BaseApiController
{
    /**
     * Handle a module image upload and return its public URL.
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,webp,svg|max:5120',
            'type' => 'required|string|in:product,category,brand,banner',
        ]);

        $file = $request->file('image');
        $type = (string) $request->input('type');
        $filename = $type . '-' . time() . '-' . Str::random(6) . '.' . $file->getClientOriginalExtension();

        $file->storeAs($type, $filename, 'public');

        return $this->successResponse([
            'url' => "/storage/{$type}/{$filename}",
        ], 'Image uploaded successfully');
    }
}
