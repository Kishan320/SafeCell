<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\UserAddress;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AddressController extends BaseApiController
{
    public function index(Request $request): JsonResponse
    {
        $addresses = UserAddress::where('user_id', $request->user()->id)
            ->orderBy('is_default', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();

        return $this->successResponse($addresses);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email',
            'address_type' => 'nullable|string|in:home,work,other',
            'address_line_1' => 'required|string|max:255',
            'address_line_2' => 'nullable|string|max:255',
            'city' => 'required|string|max:100',
            'state' => 'required|string|max:100',
            'postal_code' => 'required|string|max:20',
            'country' => 'nullable|string|max:100',
            'is_default' => 'nullable|boolean',
        ]);

        $userId = $request->user()->id;

        if (!empty($validated['is_default'])) {
            UserAddress::where('user_id', $userId)->update(['is_default' => false]);
        } else {
            // If user has no existing addresses, make this one default
            $hasExisting = UserAddress::where('user_id', $userId)->exists();
            $validated['is_default'] = !$hasExisting;
        }

        $validated['user_id'] = $userId;
        $address = UserAddress::create($validated);

        return $this->successResponse($address, 'Address created successfully', 201);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $address = UserAddress::where('user_id', $request->user()->id)->where('id', $id)->firstOrFail();

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'phone' => 'sometimes|required|string|max:20',
            'email' => 'nullable|email',
            'address_type' => 'nullable|string|in:home,work,other',
            'address_line_1' => 'sometimes|required|string|max:255',
            'address_line_2' => 'nullable|string|max:255',
            'city' => 'sometimes|required|string|max:100',
            'state' => 'sometimes|required|string|max:100',
            'postal_code' => 'sometimes|required|string|max:20',
            'country' => 'nullable|string|max:100',
            'is_default' => 'nullable|boolean',
        ]);

        if (!empty($validated['is_default'])) {
            UserAddress::where('user_id', $request->user()->id)->update(['is_default' => false]);
        }

        $address->update($validated);

        return $this->successResponse($address, 'Address updated successfully');
    }

    public function destroy(Request $request, int $id): JsonResponse
    {
        $address = UserAddress::where('user_id', $request->user()->id)->where('id', $id)->firstOrFail();
        $wasDefault = $address->is_default;
        $address->delete();

        if ($wasDefault) {
            $next = UserAddress::where('user_id', $request->user()->id)->first();
            if ($next) {
                $next->update(['is_default' => true]);
            }
        }

        return $this->successResponse(null, 'Address deleted successfully');
    }

    public function setDefault(Request $request, int $id): JsonResponse
    {
        $userId = $request->user()->id;
        $address = UserAddress::where('user_id', $userId)->where('id', $id)->firstOrFail();

        UserAddress::where('user_id', $userId)->update(['is_default' => false]);
        $address->update(['is_default' => true]);

        return $this->successResponse($address, 'Default address updated');
    }
}
