<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CartController extends BaseApiController
{
    protected function getOrCreateCart(Request $request): Cart
    {
        $user = $request->user('sanctum');
        $sessionId = $request->header('X-Session-Id') ?: $request->input('session_id');

        if ($user) {
            $cart = Cart::firstOrCreate(['user_id' => $user->id]);
            // If user had a guest session cart, merge it
            if ($sessionId) {
                $guestCart = Cart::where('session_id', $sessionId)->whereNull('user_id')->first();
                if ($guestCart && $guestCart->id !== $cart->id) {
                    foreach ($guestCart->items as $item) {
                        $existing = CartItem::where('cart_id', $cart->id)
                            ->where('product_id', $item->product_id)
                            ->where('variant_id', $item->variant_id)
                            ->first();

                        if ($existing) {
                            $existing->quantity += $item->quantity;
                            $existing->save();
                        } else {
                            $item->cart_id = $cart->id;
                            $item->save();
                        }
                    }
                    $guestCart->delete();
                }
            }
            return $cart;
        }

        if (!$sessionId) {
            $sessionId = Str::uuid()->toString();
        }

        return Cart::firstOrCreate(['session_id' => $sessionId]);
    }

    public function index(Request $request): JsonResponse
    {
        $cart = $this->getOrCreateCart($request);
        $cart->load(['items.product.primaryImage', 'items.product.brand', 'items.variant']);

        $items = $cart->items->map(function ($item) {
            return [
                'id' => $item->id,
                'product_id' => $item->product_id,
                'variant_id' => $item->variant_id,
                'name' => $item->product->name ?? 'Product',
                'slug' => $item->product->slug ?? '',
                'unit' => $item->product->unit ?? '',
                'variant_name' => $item->variant->variant_name ?? null,
                'price' => (float) $item->price,
                'formatted_price' => '₹' . number_format($item->price, 2),
                'quantity' => (int) $item->quantity,
                'subtotal' => round($item->price * $item->quantity, 2),
                'formatted_subtotal' => '₹' . number_format($item->price * $item->quantity, 2),
                'image' => $item->product->thumbnail ?? ($item->product->primaryImage->image ?? '/storage/def.png'),
                'stock' => $item->product->stock ?? 0,
            ];
        });

        $subtotal = round($items->sum('subtotal'), 2);
        $freeShippingMin = 499.00;
        $shippingFee = $subtotal >= $freeShippingMin || $subtotal == 0 ? 0.00 : 50.00;
        $total = round($subtotal + $shippingFee, 2);

        return $this->successResponse([
            'cart_id' => $cart->id,
            'session_id' => $cart->session_id,
            'items' => $items,
            'items_count' => (int) $items->sum('quantity'),
            'subtotal' => $subtotal,
            'formatted_subtotal' => '₹' . number_format($subtotal, 2),
            'shipping_fee' => $shippingFee,
            'formatted_shipping_fee' => $shippingFee == 0 ? 'Free' : '₹' . number_format($shippingFee, 2),
            'free_shipping_min' => $freeShippingMin,
            'free_shipping_remaining' => max(0, $freeShippingMin - $subtotal),
            'total' => $total,
            'formatted_total' => '₹' . number_format($total, 2),
        ]);
    }

    public function addItem(Request $request): JsonResponse
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'variant_id' => 'nullable|exists:product_variants,id',
            'quantity' => 'nullable|integer|min:1|max:50',
        ]);

        $product = Product::findOrFail($request->product_id);
        $variant = $request->variant_id ? ProductVariant::find($request->variant_id) : null;
        $quantity = (int) ($request->quantity ?? 1);

        // Price: use variant price if provided, otherwise final discounted price
        $price = $variant ? (float) $variant->price : (float) $product->final_price;

        $cart = $this->getOrCreateCart($request);

        $cartItem = CartItem::where('cart_id', $cart->id)
            ->where('product_id', $product->id)
            ->where('variant_id', $variant?->id)
            ->first();

        if ($cartItem) {
            $cartItem->quantity += $quantity;
            $cartItem->price = $price; // update price in case it changed
            $cartItem->save();
        } else {
            $cartItem = CartItem::create([
                'cart_id' => $cart->id,
                'product_id' => $product->id,
                'variant_id' => $variant?->id,
                'quantity' => $quantity,
                'price' => $price,
            ]);
        }

        return $this->index($request);
    }

    public function updateItem(Request $request, int $id): JsonResponse
    {
        $request->validate([
            'quantity' => 'required|integer|min:1|max:50',
        ]);

        $cart = $this->getOrCreateCart($request);
        $item = CartItem::where('cart_id', $cart->id)->where('id', $id)->firstOrFail();

        $item->quantity = $request->quantity;
        $item->save();

        return $this->index($request);
    }

    public function removeItem(Request $request, int $id): JsonResponse
    {
        $cart = $this->getOrCreateCart($request);
        CartItem::where('cart_id', $cart->id)->where('id', $id)->delete();

        return $this->index($request);
    }

    public function clear(Request $request): JsonResponse
    {
        $cart = $this->getOrCreateCart($request);
        CartItem::where('cart_id', $cart->id)->delete();

        return $this->index($request);
    }
}
