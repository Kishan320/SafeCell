<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Brand;
use Illuminate\Http\JsonResponse;

class BrandController extends BaseApiController
{
    public function index(): JsonResponse
    {
        $brands = Brand::where('status', true)
            ->withCount('products')
            ->orderBy('name')
            ->get();

        return $this->successResponse($brands);
    }
}
