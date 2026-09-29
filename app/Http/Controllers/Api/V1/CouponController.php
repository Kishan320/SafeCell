<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Coupon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CouponController extends BaseApiController
{
    public function validateCoupon(Request $request): JsonResponse
    {
        $request->validate([
            'code' => 'required|string',
            'subtotal' => 'required|numeric|min:0',
        ]);

        $code = strtoupper(trim($request->code));
        $subtotal = (float) $request->subtotal;

        $coupon = Coupon::where('code', $code)->first();

        if (!$coupon) {
            return $this->errorResponse('Invalid coupon code.', 404);
        }

        if (!$coupon->status) {
            return $this->errorResponse('This coupon has expired or is disabled.', 422);
        }

        $now = now()->startOfDay();
        if ($coupon->start_date && $now->lt($coupon->start_date)) {
            return $this->errorResponse('This coupon is not active yet.', 422);
        }

        if ($coupon->end_date && $now->gt($coupon->end_date)) {
            return $this->errorResponse('This coupon has expired.', 422);
        }

        if ($coupon->usage_limit && $coupon->used_count >= $coupon->usage_limit) {
            return $this->errorResponse('Coupon usage limit reached.', 422);
        }

        if ($subtotal < (float) $coupon->min_purchase) {
            return $this->errorResponse(
                'Minimum order value of ₹' . number_format($coupon->min_purchase, 2) . ' required to apply this coupon.',
                422
            );
        }

        $discount = $coupon->calculateDiscount($subtotal);
        $finalTotal = max(0, round($subtotal - $discount, 2));

        return $this->successResponse([
            'code' => $coupon->code,
            'title' => $coupon->title,
            'discount_type' => $coupon->type,
            'discount_value' => (float) $coupon->value,
            'discount_amount' => $discount,
            'formatted_discount' => '₹' . number_format($discount, 2),
            'subtotal' => $subtotal,
            'new_total' => $finalTotal,
        ], 'Coupon applied successfully!');
    }
}
