<?php

namespace Database\Seeders;

use App\Models\ContactMessage;
use App\Models\Coupon;
use App\Models\CouponUsage;
use App\Models\InventoryTransaction;
use App\Models\NewsletterSubscriber;
use App\Models\Order;
use App\Models\OrderAddress;
use App\Models\OrderItem;
use App\Models\OrderStatusHistory;
use App\Models\Payment;
use App\Models\Product;
use App\Models\ProductReview;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class OrderAndEngagementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::with('defaultAddress')->get()->keyBy('email');
        $products = Product::with('variants')->get()->keyBy('slug');
        $coupons = Coupon::all()->keyBy('code');

        $orderedQuantities = $this->seedOrders($users, $products, $coupons);
        $this->seedInventoryTransactions($products, $orderedQuantities);
        $this->seedReviews($users, $products);
        $this->seedContactMessages();
        $this->seedNewsletterSubscribers();
    }

    /**
     * Seed realistic orders across the last 14 days (covering every day of the last 7 days for dashboard charts).
     *
     * @param  Collection<string, User>  $users
     * @param  Collection<string, Product>  $products
     * @param  Collection<string, Coupon>  $coupons
     * @return array<int, int> Map of product_id => total non-cancelled quantity deducted
     */
    private function seedOrders(
        Collection $users,
        Collection $products,
        Collection $coupons
    ): array {
        $ordersSpec = [
            [
                'order_number' => 'SC-2026-1001',
                'email' => 'customer@safecell.com',
                'days_ago' => 13,
                'order_status' => 'delivered',
                'payment_method' => 'razorpay',
                'payment_status' => 'paid',
                'coupon_code' => 'SAFECELL10',
                'notes' => 'Please call before delivery.',
                'items' => [
                    ['slug' => 'safecell-cellular-barrier-recovery-serum', 'quantity' => 1],
                    ['slug' => 'safecell-invisible-fluid-sunscreen-spf-50-pa', 'quantity' => 1],
                ],
            ],
            [
                'order_number' => 'SC-2026-1002',
                'email' => 'ananya.verma@example.com',
                'days_ago' => 11,
                'order_status' => 'delivered',
                'payment_method' => 'razorpay',
                'payment_status' => 'paid',
                'coupon_code' => 'GLOW20',
                'notes' => null,
                'items' => [
                    ['slug' => 'safecell-15-vitamin-c-ferulic-radiance-elixir', 'quantity' => 1],
                    ['slug' => 'safecell-multi-hyaluronic-dewy-moisture-cream', 'quantity' => 1],
                ],
            ],
            [
                'order_number' => 'SC-2026-1003',
                'email' => 'rohan.kapoor@example.com',
                'days_ago' => 9,
                'order_status' => 'delivered',
                'payment_method' => 'cod',
                'payment_status' => 'paid',
                'coupon_code' => null,
                'notes' => 'Leave at reception desk.',
                'items' => [
                    ['slug' => 'safecell-10-niacinamide-zinc-clarifying-serum', 'quantity' => 1],
                    ['slug' => 'safecell-2-salicylic-acid-clarifying-cleanser', 'quantity' => 1],
                ],
            ],
            [
                'order_number' => 'SC-2026-1004',
                'email' => 'customer@safecell.com',
                'days_ago' => 7,
                'order_status' => 'cancelled',
                'payment_method' => 'razorpay',
                'payment_status' => 'refunded',
                'coupon_code' => null,
                'notes' => 'Ordered wrong shade/variant by mistake.',
                'items' => [
                    ['slug' => 'safecell-mineral-matte-sunscreen-spf-50-pa', 'quantity' => 1],
                ],
            ],
            [
                'order_number' => 'SC-2026-1005',
                'email' => 'meera.iyer@example.com',
                'days_ago' => 6,
                'order_status' => 'delivered',
                'payment_method' => 'razorpay',
                'payment_status' => 'paid',
                'coupon_code' => 'FLAT100',
                'notes' => null,
                'items' => [
                    ['slug' => 'safecell-peptide-firming-body-milk', 'quantity' => 2],
                    ['slug' => 'safecell-ceramide-lip-butter-rescue-balm', 'quantity' => 1],
                ],
            ],
            [
                'order_number' => 'SC-2026-1006',
                'email' => 'vikram.nair@example.com',
                'days_ago' => 5,
                'order_status' => 'delivered',
                'payment_method' => 'cod',
                'payment_status' => 'paid',
                'coupon_code' => null,
                'notes' => 'Deliver between 10 AM and 4 PM.',
                'items' => [
                    ['slug' => 'safecell-amino-acid-gentle-foaming-face-wash', 'quantity' => 2],
                    ['slug' => 'safecell-cica-calm-oil-free-water-gel', 'quantity' => 1],
                ],
            ],
            [
                'order_number' => 'SC-2026-1007',
                'email' => 'priya.deshmukh@example.com',
                'days_ago' => 4,
                'order_status' => 'delivered',
                'payment_method' => 'razorpay',
                'payment_status' => 'paid',
                'coupon_code' => 'GLOW20',
                'notes' => 'Gift wrap if possible.',
                'items' => [
                    ['slug' => 'safecell-everyday-radiant-glass-skin-discovery-kit', 'quantity' => 1],
                ],
            ],
            [
                'order_number' => 'SC-2026-1008',
                'email' => 'customer@safecell.com',
                'days_ago' => 3,
                'order_status' => 'shipped',
                'payment_method' => 'razorpay',
                'payment_status' => 'paid',
                'coupon_code' => 'RADIANCE15',
                'notes' => null,
                'items' => [
                    ['slug' => 'safecell-03-retinol-bakuchiol-youth-serum', 'quantity' => 1],
                    ['slug' => 'safecell-deep-barrier-restorative-night-mask', 'quantity' => 1],
                ],
            ],
            [
                'order_number' => 'SC-2026-1009',
                'email' => 'kabir.malhotra@example.com',
                'days_ago' => 3,
                'order_status' => 'shipped',
                'payment_method' => 'cod',
                'payment_status' => 'pending',
                'coupon_code' => null,
                'notes' => null,
                'items' => [
                    ['slug' => 'safecell-2-bha-pore-clarifying-tonic', 'quantity' => 1],
                    ['slug' => 'safecell-10-aha-bha-smoothing-body-exfoliator', 'quantity' => 1],
                ],
            ],
            [
                'order_number' => 'SC-2026-1010',
                'email' => 'diya.patel@example.com',
                'days_ago' => 2,
                'order_status' => 'shipped',
                'payment_method' => 'razorpay',
                'payment_status' => 'paid',
                'coupon_code' => 'SAFECELL10',
                'notes' => null,
                'items' => [
                    ['slug' => 'safecell-under-eye-peptide-brightening-gel', 'quantity' => 1],
                    ['slug' => 'safecell-peptide-sheer-rose-lip-cheek-tint-balm', 'quantity' => 2],
                ],
            ],
            [
                'order_number' => 'SC-2026-1011',
                'email' => 'ananya.verma@example.com',
                'days_ago' => 1,
                'order_status' => 'processing',
                'payment_method' => 'razorpay',
                'payment_status' => 'paid',
                'coupon_code' => 'RADIANCE15',
                'notes' => null,
                'items' => [
                    ['slug' => 'safecell-organic-squalane-rosehip-glow-facial-oil', 'quantity' => 1],
                    ['slug' => 'safecell-oat-ceramide-soothing-body-cream', 'quantity' => 1],
                ],
            ],
            [
                'order_number' => 'SC-2026-1012',
                'email' => 'customer@safecell.com',
                'days_ago' => 1,
                'order_status' => 'processing',
                'payment_method' => 'cod',
                'payment_status' => 'pending',
                'coupon_code' => null,
                'notes' => 'Ring doorbell twice.',
                'items' => [
                    ['slug' => 'safecell-invisible-fluid-sunscreen-spf-50-pa', 'quantity' => 2],
                ],
            ],
            [
                'order_number' => 'SC-2026-1013',
                'email' => 'meera.iyer@example.com',
                'days_ago' => 0,
                'order_status' => 'pending',
                'payment_method' => 'cod',
                'payment_status' => 'pending',
                'coupon_code' => null,
                'notes' => null,
                'items' => [
                    ['slug' => 'safecell-ceramide-lip-butter-rescue-balm', 'quantity' => 1],
                ],
            ],
            [
                'order_number' => 'SC-2026-1014',
                'email' => null,
                'days_ago' => 0,
                'order_status' => 'pending',
                'payment_method' => 'razorpay',
                'payment_status' => 'paid',
                'coupon_code' => 'SAFECELL10',
                'notes' => 'Guest checkout order.',
                'guest_address' => [
                    'name' => 'Neha Kulkarni',
                    'phone' => '+91 98230 11845',
                    'email' => 'neha.kulkarni@example.com',
                    'address_line_1' => '15, Prabhat Road, Deccan Gymkhana',
                    'address_line_2' => 'Near Kamla Nehru Park',
                    'city' => 'Pune',
                    'state' => 'Maharashtra',
                    'postal_code' => '411004',
                ],
                'items' => [
                    ['slug' => 'safecell-cellular-barrier-recovery-serum', 'quantity' => 1],
                    ['slug' => 'safecell-multi-hyaluronic-dewy-moisture-cream', 'quantity' => 1],
                ],
            ],
        ];

        $netProductQuantities = [];

        foreach ($ordersSpec as $index => $spec) {
            $user = $spec['email'] ? ($users->get($spec['email']) ?? null) : null;
            $createdAt = $spec['days_ago'] === 0
                ? now()->subHours(2 + ($index % 4))
                : now()->subDays($spec['days_ago'])->setTime(11 + ($index % 7), 15 + ($index * 3 % 40));

            $subtotal = 0.00;
            $orderItemsPayload = [];

            foreach ($spec['items'] as $itemSpec) {
                $product = $products->get($itemSpec['slug']);
                if (! $product) {
                    continue;
                }

                $qty = (int) $itemSpec['quantity'];
                $price = (float) $product->final_price;
                $itemSubtotal = round($price * $qty, 2);
                $subtotal += $itemSubtotal;

                $variant = $product->variants->first();
                $orderItemsPayload[] = [
                    'product_id' => $product->id,
                    'variant_id' => $variant?->id,
                    'product_name' => $product->name.($variant ? " ({$variant->variant_name})" : ''),
                    'product_sku' => $variant?->sku ?? $product->sku,
                    'product_image' => $product->thumbnail,
                    'price' => $price,
                    'quantity' => $qty,
                    'subtotal' => $itemSubtotal,
                ];

                if ($spec['order_status'] !== 'cancelled') {
                    $netProductQuantities[$product->id] = ($netProductQuantities[$product->id] ?? 0) + $qty;
                }
            }

            $existingOrder = Order::where('order_number', $spec['order_number'])->first();
            if ($existingOrder) {
                continue;
            }

            $discountAmount = 0.00;
            $appliedCoupon = null;
            if (! empty($spec['coupon_code'])) {
                $coupon = $coupons->get($spec['coupon_code']);
                if ($coupon && $coupon->isValidForAmount($subtotal)) {
                    $discountAmount = $coupon->calculateDiscount($subtotal);
                    $appliedCoupon = $coupon;
                }
            }

            $shippingAmount = ($subtotal - $discountAmount) >= 499.00 ? 0.00 : 50.00;
            $totalAmount = round(max(0, ($subtotal - $discountAmount) + $shippingAmount), 2);

            $order = new Order([
                'order_number' => $spec['order_number'],
                'user_id' => $user?->id,
                'subtotal' => round($subtotal, 2),
                'discount_amount' => $discountAmount,
                'shipping_amount' => $shippingAmount,
                'tax_amount' => 0.00,
                'total_amount' => $totalAmount,
                'coupon_code' => $appliedCoupon?->code,
                'payment_method' => $spec['payment_method'],
                'payment_status' => $spec['payment_status'],
                'order_status' => $spec['order_status'],
                'notes' => $spec['notes'],
            ]);
            $order->created_at = $createdAt;
            $order->updated_at = $createdAt;
            $order->save();

            foreach ($orderItemsPayload as $itemPayload) {
                $itemPayload['order_id'] = $order->id;
                $orderItem = new OrderItem($itemPayload);
                $orderItem->created_at = $createdAt;
                $orderItem->updated_at = $createdAt;
                $orderItem->save();
            }

            $addr = $user?->defaultAddress;
            $guestAddr = $spec['guest_address'] ?? null;

            OrderAddress::create([
                'order_id' => $order->id,
                'type' => 'shipping',
                'name' => $addr?->name ?? ($guestAddr['name'] ?? 'SafeCell Customer'),
                'phone' => $addr?->phone ?? ($guestAddr['phone'] ?? '+91 90000 00000'),
                'email' => $addr?->email ?? ($guestAddr['email'] ?? $user?->email),
                'address_line_1' => $addr?->address_line_1 ?? ($guestAddr['address_line_1'] ?? 'BKC Horizon Tower'),
                'address_line_2' => $addr?->address_line_2 ?? ($guestAddr['address_line_2'] ?? null),
                'city' => $addr?->city ?? ($guestAddr['city'] ?? 'Mumbai'),
                'state' => $addr?->state ?? ($guestAddr['state'] ?? 'Maharashtra'),
                'postal_code' => $addr?->postal_code ?? ($guestAddr['postal_code'] ?? '400051'),
                'country' => 'India',
            ]);

            $this->seedOrderHistories($order, $createdAt, $user?->name ?? ($guestAddr['name'] ?? 'Guest'));
            $this->seedOrderPayment($order, $createdAt);

            if ($appliedCoupon) {
                CouponUsage::create([
                    'coupon_id' => $appliedCoupon->id,
                    'user_id' => $user?->id,
                    'order_id' => $order->id,
                ]);
            }
        }

        // Sync coupon used_count with actual coupon_usages records
        foreach ($coupons as $coupon) {
            $usageCount = CouponUsage::where('coupon_id', $coupon->id)->count();
            $coupon->update(['used_count' => $usageCount]);
        }

        return $netProductQuantities;
    }

    /**
     * Create chronological order status history milestones for an order.
     */
    private function seedOrderHistories(Order $order, Carbon $createdAt, string $customerName): void
    {
        $milestones = [
            [
                'status' => 'pending',
                'comment' => 'Order placed successfully via '.strtoupper($order->payment_method),
                'created_by' => $customerName,
                'at' => $createdAt,
            ],
        ];

        if (in_array($order->order_status, ['processing', 'shipped', 'delivered'], true)) {
            $milestones[] = [
                'status' => 'processing',
                'comment' => 'Formulations quality-checked and packed at SafeCell Mumbai fulfillment center.',
                'created_by' => 'SafeCell Admin',
                'at' => $createdAt->copy()->addHours(4),
            ];
        }

        if (in_array($order->order_status, ['shipped', 'delivered'], true)) {
            $milestones[] = [
                'status' => 'shipped',
                'comment' => 'Dispatched via BlueDart Express (AWB: BD'.(88001000 + $order->id).').',
                'created_by' => 'SafeCell Admin',
                'at' => $createdAt->copy()->addHours(14),
            ];
        }

        if ($order->order_status === 'delivered') {
            $milestones[] = [
                'status' => 'delivered',
                'comment' => 'Package delivered to recipient.',
                'created_by' => 'Courier Partner',
                'at' => $createdAt->copy()->addDays(2),
            ];
        }

        if ($order->order_status === 'cancelled') {
            $milestones[] = [
                'status' => 'cancelled',
                'comment' => 'Cancelled by customer prior to dispatch; full refund initiated.',
                'created_by' => $customerName,
                'at' => $createdAt->copy()->addHours(3),
            ];
        }

        foreach ($milestones as $step) {
            $history = new OrderStatusHistory([
                'order_id' => $order->id,
                'status' => $step['status'],
                'comment' => $step['comment'],
                'created_by' => $step['created_by'],
            ]);
            $history->created_at = $step['at'];
            $history->updated_at = $step['at'];
            $history->save();
        }
    }

    /**
     * Create payment record corresponding to the order's payment method and status.
     */
    private function seedOrderPayment(Order $order, Carbon $createdAt): void
    {
        $paymentStatusMap = [
            'paid' => 'successful',
            'pending' => 'pending',
            'failed' => 'failed',
            'refunded' => 'refunded',
        ];

        $mappedStatus = $paymentStatusMap[$order->payment_status] ?? 'pending';
        $txnId = $order->payment_method === 'razorpay'
            ? 'pay_SC'.str_pad((string) $order->id, 6, '0', STR_PAD_LEFT).'RZP'
            : 'COD-'.$order->order_number;

        $details = $order->payment_method === 'razorpay'
            ? [
                'gateway' => 'razorpay',
                'method' => 'upi',
                'vpa' => 'customer@okhdfcbank',
                'captured' => $mappedStatus === 'successful',
            ]
            : [
                'gateway' => 'cod',
                'collection_mode' => $mappedStatus === 'successful' ? 'UPI on Delivery' : 'Pending Cash/UPI',
            ];

        $payment = new Payment([
            'order_id' => $order->id,
            'user_id' => $order->user_id,
            'payment_method' => $order->payment_method,
            'transaction_id' => $txnId,
            'amount' => $order->total_amount,
            'currency' => 'INR',
            'status' => $mappedStatus,
            'payment_details_json' => $details,
        ]);
        $payment->created_at = $createdAt;
        $payment->updated_at = $createdAt;
        $payment->save();
    }

    /**
     * Seed initial batch receipts, order deductions, returns, and audit adjustments in inventory_transactions.
     *
     * @param  Collection<string, Product>  $products
     * @param  array<int, int>  $orderedQuantities
     */
    private function seedInventoryTransactions(
        Collection $products,
        array $orderedQuantities
    ): void {
        foreach ($products as $product) {
            $deducted = $orderedQuantities[$product->id] ?? 0;
            $initialRef = 'INIT-BATCH-'.$product->sku;

            InventoryTransaction::firstOrCreate(
                ['product_id' => $product->id, 'reference' => $initialRef],
                [
                    'variant_id' => null,
                    'quantity' => $product->stock + $deducted,
                    'type' => 'stock_in',
                    'notes' => 'Initial production batch received at SafeCell BKC warehouse',
                ]
            );
        }

        // Record order_deduction and order_return transactions idempotently from seeded orders
        $orders = Order::with('items')->where('order_number', 'like', 'SC-2026-%')->get();
        foreach ($orders as $order) {
            foreach ($order->items as $item) {
                if (! $item->product_id) {
                    continue;
                }

                InventoryTransaction::firstOrCreate(
                    [
                        'product_id' => $item->product_id,
                        'type' => 'order_deduction',
                        'reference' => $order->order_number,
                    ],
                    [
                        'variant_id' => $item->variant_id,
                        'quantity' => -$item->quantity,
                        'notes' => 'Stock deduction for order '.$order->order_number,
                    ]
                );

                if ($order->order_status === 'cancelled') {
                    InventoryTransaction::firstOrCreate(
                        [
                            'product_id' => $item->product_id,
                            'type' => 'order_return',
                            'reference' => $order->order_number,
                        ],
                        [
                            'variant_id' => $item->variant_id,
                            'quantity' => $item->quantity,
                            'notes' => 'Restocked due to order cancellation '.$order->order_number,
                        ]
                    );
                }
            }
        }

        // Sample warehouse audit adjustment transactions
        $discoveryKit = $products->get('safecell-everyday-radiant-glass-skin-discovery-kit');
        if ($discoveryKit) {
            InventoryTransaction::firstOrCreate(
                ['product_id' => $discoveryKit->id, 'reference' => 'ADJ-AUDIT-001'],
                [
                    'variant_id' => null,
                    'quantity' => -2,
                    'type' => 'adjustment',
                    'notes' => 'Pulled 2 kits for dermatologist PR seeding.',
                ]
            );
        }

        $eyeGel = $products->get('safecell-under-eye-peptide-brightening-gel');
        if ($eyeGel) {
            InventoryTransaction::firstOrCreate(
                ['product_id' => $eyeGel->id, 'reference' => 'ADJ-AUDIT-002'],
                [
                    'variant_id' => null,
                    'quantity' => -1,
                    'type' => 'adjustment',
                    'notes' => 'Damaged outer carton removed during shelf audit.',
                ]
            );
        }
    }

    /**
     * Seed multi-customer reviews (approved, pending, rejected) and synchronize product ratings.
     *
     * @param  Collection<string, User>  $users
     * @param  Collection<string, Product>  $products
     */
    private function seedReviews(
        Collection $users,
        Collection $products
    ): void {
        $reviewerPool = [
            $users->get('customer@safecell.com'),
            $users->get('ananya.verma@example.com'),
            $users->get('rohan.kapoor@example.com'),
            $users->get('meera.iyer@example.com'),
            $users->get('vikram.nair@example.com'),
            $users->get('priya.deshmukh@example.com'),
            $users->get('kabir.malhotra@example.com'),
            $users->get('diya.patel@example.com'),
        ];
        $reviewerPool = array_values(array_filter($reviewerPool));

        $approvedSnippets = [
            ['rating' => 5, 'title' => 'Transformed my skin barrier in one week', 'comment' => 'Absorbs rapidly without leaving any sticky film. My redness around the cheeks calmed down within five days of consistent AM/PM use.'],
            ['rating' => 5, 'title' => 'Noticeable glass-skin glow', 'comment' => 'Lightweight texture that layers seamlessly under sunscreen and makeup. Zero irritation on my sensitive skin.'],
            ['rating' => 4, 'title' => 'Gentle and effective daily essential', 'comment' => 'Really impressed by the formulation quality and clean ingredient list. Seeing steady improvement in skin texture after two weeks.'],
            ['rating' => 5, 'title' => 'Worth every rupee — dermatologist grade', 'comment' => 'No strong artificial perfume and delivers genuine hydration through humid weather as well as AC rooms. Already on my second bottle!'],
            ['rating' => 4, 'title' => 'Great formula and minimal packaging', 'comment' => 'Love how balanced my T-zone stays now. Shipping from SafeCell was quick and the bottle arrived well cushioned.'],
        ];

        $productIndex = 0;
        foreach ($products as $product) {
            $reviewCountForProduct = $product->is_bestseller ? 3 : 2;

            for ($r = 0; $r < $reviewCountForProduct; $r++) {
                $reviewer = $reviewerPool[($productIndex + $r) % count($reviewerPool)];
                $snippet = $approvedSnippets[($productIndex + $r) % count($approvedSnippets)];

                ProductReview::firstOrCreate(
                    ['product_id' => $product->id, 'user_id' => $reviewer->id],
                    [
                        'rating' => $snippet['rating'],
                        'title' => $snippet['title'],
                        'comment' => $snippet['comment'],
                        'status' => 'approved',
                    ]
                );
            }

            $productIndex++;
        }

        // Add pending & rejected reviews so Admin -> Reviews moderation queue is active
        $moderationReviews = [
            [
                'slug' => 'safecell-cellular-barrier-recovery-serum',
                'email' => 'kabir.malhotra@example.com',
                'rating' => 5,
                'title' => 'Saved my skin after retinol over-exfoliation',
                'comment' => 'I overdid my active acids last month and this serum rebuilt my moisture barrier in just four nights. Pure magic.',
                'status' => 'pending',
            ],
            [
                'slug' => 'safecell-15-vitamin-c-ferulic-radiance-elixir',
                'email' => 'diya.patel@example.com',
                'rating' => 4,
                'title' => 'Brightens post-acne marks without stinging',
                'comment' => 'Unlike other 15% Vitamin C drops, this one does not oxidize quickly or tingle uncomfortably. Skin looks noticeably fresher.',
                'status' => 'pending',
            ],
            [
                'slug' => 'safecell-invisible-fluid-sunscreen-spf-50-pa',
                'email' => 'ananya.verma@example.com',
                'rating' => 5,
                'title' => 'Finally a true zero-white-cast SPF',
                'comment' => 'Blends in ten seconds flat and leaves a satin finish even in Mumbai humidity. Does not sting around the eyes.',
                'status' => 'pending',
            ],
            [
                'slug' => 'safecell-2-salicylic-acid-clarifying-cleanser',
                'email' => 'siddharth.rao@example.com',
                'rating' => 2,
                'title' => 'Promo link spam test',
                'comment' => 'Check out discount deals on external sites — unrelated promotional message.',
                'status' => 'rejected',
            ],
        ];

        foreach ($moderationReviews as $mod) {
            $product = $products->get($mod['slug']);
            $user = $users->get($mod['email']);
            if (! $product || ! $user) {
                continue;
            }

            ProductReview::firstOrCreate(
                ['product_id' => $product->id, 'user_id' => $user->id],
                [
                    'rating' => $mod['rating'],
                    'title' => $mod['title'],
                    'comment' => $mod['comment'],
                    'status' => $mod['status'],
                ]
            );
        }

        // Recalculate rating and reviews_count on all products based on approved reviews
        foreach ($products as $product) {
            $approvedQuery = ProductReview::where('product_id', $product->id)->where('status', 'approved');
            $count = $approvedQuery->count();
            $avg = $count > 0 ? round((float) $approvedQuery->avg('rating'), 2) : 5.00;

            $product->update([
                'rating' => $avg,
                'reviews_count' => $count,
            ]);
        }
    }

    /**
     * Seed customer contact inquiries across unread, read, and replied states.
     */
    private function seedContactMessages(): void
    {
        $messages = [
            [
                'name' => 'Riya Sen',
                'email' => 'riya.sen@example.com',
                'phone' => '+91 98301 77412',
                'subject' => 'Routine recommendation for combination acne-prone skin',
                'message' => 'Hi SafeCell team! Can I layer the 10% Niacinamide Serum underneath the Invisible Fluid Sunscreen in the morning routine?',
                'status' => 'unread',
            ],
            [
                'name' => 'Arjun Mehta',
                'email' => 'arjun.mehta@example.com',
                'phone' => '+91 98204 55190',
                'subject' => 'Corporate gifting inquiry for 50 Discovery Kits',
                'message' => 'We are planning wellness hampers for our Mumbai leadership offsite next month and would love bulk pricing for the Radiant Glass Skin Discovery Kit.',
                'status' => 'unread',
            ],
            [
                'name' => 'Sneha Krishnan',
                'email' => 'sneha.k@example.com',
                'phone' => '+91 98402 19384',
                'subject' => 'Pregnancy-safe routine check',
                'message' => 'Could you confirm whether the Cellular Barrier Recovery Serum and Peptide Firming Body Milk are safe to use during pregnancy?',
                'status' => 'read',
            ],
            [
                'name' => 'Aarav Sharma',
                'email' => 'customer@safecell.com',
                'phone' => '+91 91234 56789',
                'subject' => 'Question regarding order SC-2026-1008 dispatch',
                'message' => 'Hello, I received the BlueDart tracking ID for my shipped order. Could you confirm expected delivery date in Bandra West?',
                'status' => 'replied',
            ],
            [
                'name' => 'Tanvi Joshi',
                'email' => 'tanvi.joshi@example.com',
                'phone' => '+91 97650 31820',
                'subject' => 'Restock ETA for Under-Eye Peptide Brightening Gel',
                'message' => 'I noticed stock is running low on the 15ml Under-Eye Peptide Gel. When will the next fresh batch arrive?',
                'status' => 'read',
            ],
            [
                'name' => 'Devansh Gupta',
                'email' => 'devansh.g@example.com',
                'phone' => '+91 99102 64588',
                'subject' => 'Salon & Dermatology clinic partnership',
                'message' => 'I run a dermatology aesthetic clinic in South Delhi and would like to stock SafeCell Clinical serums for post-procedure care.',
                'status' => 'replied',
            ],
        ];

        foreach ($messages as $msg) {
            ContactMessage::firstOrCreate(
                ['email' => $msg['email'], 'subject' => $msg['subject']],
                $msg
            );
        }
    }

    /**
     * Seed newsletter subscribers list.
     */
    private function seedNewsletterSubscribers(): void
    {
        $subscribers = [
            ['email' => 'customer@safecell.com', 'status' => 'active'],
            ['email' => 'ananya.verma@example.com', 'status' => 'active'],
            ['email' => 'rohan.kapoor@example.com', 'status' => 'active'],
            ['email' => 'meera.iyer@example.com', 'status' => 'active'],
            ['email' => 'vikram.nair@example.com', 'status' => 'active'],
            ['email' => 'priya.deshmukh@example.com', 'status' => 'active'],
            ['email' => 'kabir.malhotra@example.com', 'status' => 'active'],
            ['email' => 'diya.patel@example.com', 'status' => 'active'],
            ['email' => 'riya.sen@example.com', 'status' => 'active'],
            ['email' => 'neha.kulkarni@example.com', 'status' => 'active'],
            ['email' => 'arjun.mehta@example.com', 'status' => 'unsubscribed'],
            ['email' => 'siddharth.rao@example.com', 'status' => 'unsubscribed'],
        ];

        foreach ($subscribers as $sub) {
            NewsletterSubscriber::updateOrCreate(
                ['email' => $sub['email']],
                ['status' => $sub['status']]
            );
        }
    }
}
