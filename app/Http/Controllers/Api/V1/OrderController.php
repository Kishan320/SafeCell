<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Coupon;
use App\Models\CouponUsage;
use App\Models\Inventory;
use App\Models\InventoryTransaction;
use App\Models\Order;
use App\Models\OrderAddress;
use App\Models\OrderItem;
use App\Models\OrderStatusHistory;
use App\Models\Payment;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderController extends BaseApiController
{
    public function index(Request $request): JsonResponse
    {
        $orders = Order::where('user_id', $request->user()->id)
            ->with(['items.product.primaryImage', 'addresses', 'payments'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return $this->successResponse($orders);
    }

    public function show(Request $request, int $id): JsonResponse
    {
        $order = Order::where('user_id', $request->user()->id)
            ->where('id', $id)
            ->with(['items.product.primaryImage', 'addresses', 'statusHistories', 'payments'])
            ->firstOrFail();

        return $this->successResponse($order);
    }

    public function showByNumber(Request $request, string $orderNumber): JsonResponse
    {
        $order = Order::where('user_id', $request->user()->id)
            ->where('order_number', $orderNumber)
            ->with(['items.product.primaryImage', 'addresses', 'statusHistories', 'payments'])
            ->firstOrFail();

        return $this->successResponse($order);
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'address.name' => 'required|string|max:255',
            'address.phone' => 'required|string|max:20',
            'address.email' => 'nullable|email',
            'address.address_line_1' => 'required|string|max:255',
            'address.city' => 'required|string|max:100',
            'address.state' => 'required|string|max:100',
            'address.postal_code' => 'required|string|max:20',
            'payment_method' => 'required|in:cod,razorpay',
            'coupon_code' => 'nullable|string',
            'notes' => 'nullable|string',
            // Allow items passed directly or fallback to cart
            'items' => 'nullable|array',
            'items.*.product_id' => 'required_with:items|exists:products,id',
            'items.*.quantity' => 'required_with:items|integer|min:1',
            'items.*.variant_id' => 'nullable|exists:product_variants,id',
        ]);

        $user = $request->user('sanctum');
        $sessionId = $request->header('X-Session-Id') ?: $request->input('session_id');

        return DB::transaction(function () use ($request, $user, $sessionId) {
            $orderItemsData = [];
            $subtotal = 0.00;

            if ($request->has('items') && count($request->items) > 0) {
                // Items passed explicitly
                foreach ($request->items as $itemData) {
                    $product = Product::findOrFail($itemData['product_id']);
                    $variant = !empty($itemData['variant_id']) ? $product->variants()->find($itemData['variant_id']) : null;
                    $price = $variant ? (float) $variant->price : (float) $product->final_price;
                    $quantity = (int) $itemData['quantity'];
                    $itemSubtotal = round($price * $quantity, 2);
                    $subtotal += $itemSubtotal;

                    $orderItemsData[] = [
                        'product_id' => $product->id,
                        'variant_id' => $variant?->id,
                        'product_name' => $product->name . ($variant ? " ({$variant->variant_name})" : ''),
                        'product_sku' => $variant?->sku ?? $product->sku,
                        'product_image' => $product->thumbnail,
                        'price' => $price,
                        'quantity' => $quantity,
                        'subtotal' => $itemSubtotal,
                    ];
                }
            } else {
                // Fetch from cart
                $cartQuery = Cart::query();
                if ($user) {
                    $cartQuery->where('user_id', $user->id);
                } elseif ($sessionId) {
                    $cartQuery->where('session_id', $sessionId);
                }
                $cart = $cartQuery->with(['items.product', 'items.variant'])->first();

                if (!$cart || $cart->items->isEmpty()) {
                    return $this->errorResponse('Your shopping cart is empty.', 422);
                }

                foreach ($cart->items as $item) {
                    $product = $item->product;
                    $variant = $item->variant;
                    $price = (float) $item->price;
                    $quantity = (int) $item->quantity;
                    $itemSubtotal = round($price * $quantity, 2);
                    $subtotal += $itemSubtotal;

                    $orderItemsData[] = [
                        'product_id' => $product->id,
                        'variant_id' => $variant?->id,
                        'product_name' => $product->name . ($variant ? " ({$variant->variant_name})" : ''),
                        'product_sku' => $variant?->sku ?? $product->sku,
                        'product_image' => $product->thumbnail,
                        'price' => $price,
                        'quantity' => $quantity,
                        'subtotal' => $itemSubtotal,
                    ];
                }
            }

            // Coupon calculation
            $discountAmount = 0.00;
            $couponCode = null;
            if ($request->filled('coupon_code')) {
                $coupon = Coupon::where('code', strtoupper($request->coupon_code))->first();
                if ($coupon && $coupon->isValidForAmount($subtotal)) {
                    $discountAmount = $coupon->calculateDiscount($subtotal);
                    $couponCode = $coupon->code;
                    $coupon->increment('used_count');
                }
            }

            // Shipping fee (free above 499)
            $shippingAmount = ($subtotal - $discountAmount) >= 499.00 ? 0.00 : 50.00;
            $taxAmount = 0.00; // inclusive in cosmetics prices in India
            $totalAmount = round(max(0, ($subtotal - $discountAmount) + $shippingAmount + $taxAmount), 2);

            // Create Order
            $order = Order::create([
                'user_id' => $user?->id,
                'subtotal' => $subtotal,
                'discount_amount' => $discountAmount,
                'shipping_amount' => $shippingAmount,
                'tax_amount' => $taxAmount,
                'total_amount' => $totalAmount,
                'coupon_code' => $couponCode,
                'payment_method' => $request->payment_method,
                'payment_status' => $request->payment_method === 'cod' ? 'pending' : 'pending',
                'order_status' => 'pending',
                'notes' => $request->notes,
            ]);

            // Save order items & deduct inventory
            foreach ($orderItemsData as $item) {
                $item['order_id'] = $order->id;
                OrderItem::create($item);

                // Inventory deduction
                if (!empty($item['product_id'])) {
                    $product = Product::find($item['product_id']);
                    if ($product) {
                        $product->decrement('stock', $item['quantity']);

                        $inv = Inventory::where('product_id', $product->id)->first();
                        if ($inv) {
                            $inv->decrement('current_stock', $item['quantity']);
                        }

                        InventoryTransaction::create([
                            'product_id' => $product->id,
                            'variant_id' => $item['variant_id'],
                            'quantity' => -$item['quantity'],
                            'type' => 'order_deduction',
                            'reference' => $order->order_number,
                            'notes' => 'Stock deduction for order ' . $order->order_number,
                        ]);
                    }
                }
            }

            // Save Order Address
            $addr = $request->address;
            OrderAddress::create([
                'order_id' => $order->id,
                'type' => 'shipping',
                'name' => $addr['name'],
                'phone' => $addr['phone'],
                'email' => $addr['email'] ?? $user?->email,
                'address_line_1' => $addr['address_line_1'],
                'address_line_2' => $addr['address_line_2'] ?? null,
                'city' => $addr['city'],
                'state' => $addr['state'],
                'postal_code' => $addr['postal_code'],
                'country' => $addr['country'] ?? 'India',
            ]);

            // Initial status history
            OrderStatusHistory::create([
                'order_id' => $order->id,
                'status' => 'pending',
                'comment' => 'Order placed successfully via ' . strtoupper($order->payment_method),
                'created_by' => $user ? $user->name : 'Guest',
            ]);

            // Initial Payment record
            Payment::create([
                'order_id' => $order->id,
                'user_id' => $user?->id,
                'payment_method' => $order->payment_method,
                'transaction_id' => 'TXN-' . strtoupper(Str::random(10)),
                'amount' => $order->total_amount,
                'currency' => 'INR',
                'status' => 'pending',
            ]);

            // Coupon Usage
            if ($couponCode && isset($coupon)) {
                CouponUsage::create([
                    'coupon_id' => $coupon->id,
                    'user_id' => $user?->id,
                    'order_id' => $order->id,
                ]);
            }

            // Clear Cart
            if ($user) {
                CartItem::whereHas('cart', function ($q) use ($user) {
                    $q->where('user_id', $user->id);
                })->delete();
            } elseif ($sessionId) {
                CartItem::whereHas('cart', function ($q) use ($sessionId) {
                    $q->where('session_id', $sessionId);
                })->delete();
            }

            return $this->successResponse([
                'order' => $order->load(['items', 'addresses', 'statusHistories', 'payments']),
            ], 'Order placed successfully!', 201);
        });
    }

    public function cancel(Request $request, int $id): JsonResponse
    {
        $order = Order::where('user_id', $request->user()->id)
            ->where('id', $id)
            ->firstOrFail();

        if (!in_array($order->order_status, ['pending', 'processing'])) {
            return $this->errorResponse('This order cannot be cancelled as it is already ' . $order->order_status . '.', 422);
        }

        return DB::transaction(function () use ($order, $request) {
            $order->update([
                'order_status' => 'cancelled',
            ]);

            // Restock inventory
            foreach ($order->items as $item) {
                if ($item->product_id) {
                    Product::where('id', $item->product_id)->increment('stock', $item->quantity);
                    $inv = Inventory::where('product_id', $item->product_id)->first();
                    if ($inv) {
                        $inv->increment('current_stock', $item->quantity);
                    }

                    InventoryTransaction::create([
                        'product_id' => $item->product_id,
                        'variant_id' => $item->variant_id,
                        'quantity' => $item->quantity,
                        'type' => 'order_return',
                        'reference' => $order->order_number,
                        'notes' => 'Restocked due to order cancellation',
                    ]);
                }
            }

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'status' => 'cancelled',
                'comment' => $request->input('reason', 'Cancelled by customer'),
                'created_by' => $request->user()->name,
            ]);

            return $this->successResponse($order, 'Order has been cancelled successfully.');
        });
    }
}
