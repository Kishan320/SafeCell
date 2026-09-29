<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\BaseApiController;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdminCustomerController extends BaseApiController
{
    public function index(Request $request): JsonResponse
    {
        $query = User::where('role', 'customer')->withCount('orders');

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                  ->orWhere('email', 'like', "%{$s}%")
                  ->orWhere('phone', 'like', "%{$s}%");
            });
        }

        $customers = $query->orderBy('created_at', 'desc')->paginate(15);
        return $this->successResponse($customers);
    }

    public function show(int $id): JsonResponse
    {
        $customer = User::where('role', 'customer')->with(['addresses', 'orders.items'])->findOrFail($id);
        return $this->successResponse($customer);
    }

    public function toggleStatus(int $id): JsonResponse
    {
        $customer = User::where('role', 'customer')->findOrFail($id);
        $customer->status = $customer->status === 'active' ? 'inactive' : 'active';
        $customer->save();

        return $this->successResponse($customer, 'Customer status toggled to ' . $customer->status);
    }
}
