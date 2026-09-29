<?php

require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Cart;
use App\Models\Order;
use App\Models\Coupon;
use App\Models\Inventory;
use App\Models\SiteSetting;
use Illuminate\Http\Request;

echo "\n=======================================================\n";
echo "   SAFECELL E-COMMERCE FULL PLATFORM VERIFICATION TEST\n";
echo "=======================================================\n\n";

$passCount = 0;
$failCount = 0;

function assertTest($description, $condition) {
    global $passCount, $failCount;
    if ($condition) {
        echo " [PASS] $description\n";
        $passCount++;
    } else {
        echo " [FAIL] $description\n";
        $failCount++;
    }
}

// 1. Verify Database Records
echo "--- 1. DATABASE DATA INTEGRITY ---\n";
assertTest("Users table seeded with admin & customer", User::count() >= 2);
assertTest("Categories table seeded with skincare taxonomy", Category::count() >= 8);
assertTest("Brands table seeded with premium cosmetics brands", Brand::count() >= 6);
assertTest("Products table populated with luxury formulas", Product::count() >= 16);
assertTest("Inventory records linked to products", Inventory::count() >= 16);
assertTest("Coupons available for promotions", Coupon::count() >= 3);
assertTest("Site settings configured", SiteSetting::count() >= 5);

// 2. Test Customer Authentication API
echo "\n--- 2. AUTHENTICATION & SANCTUM TOKENS ---\n";
$authController = app(\App\Http\Controllers\Api\V1\AuthController::class);

$loginReq = Request::create('/api/v1/login', 'POST', [
    'email' => 'customer@safecell.com',
    'password' => 'password',
]);
$loginResp = $authController->login($loginReq);
$loginData = json_decode($loginResp->getContent(), true);

assertTest("Customer login successful (200 OK)", $loginResp->getStatusCode() === 200 && ($loginData['success'] ?? false));
$customerToken = $loginData['data']['token'] ?? null;
assertTest("Customer Sanctum plainTextToken issued", !empty($customerToken));

// Test Admin Login
$adminLoginReq = Request::create('/api/v1/login', 'POST', [
    'email' => 'admin@safecell.com',
    'password' => 'password',
]);
$adminResp = $authController->login($adminLoginReq);
$adminData = json_decode($adminResp->getContent(), true);
assertTest("Admin login successful (200 OK)", $adminResp->getStatusCode() === 200 && ($adminData['data']['user']['role'] ?? '') === 'admin');
$adminToken = $adminData['data']['token'] ?? null;

// 3. Test Storefront Catalog APIs
echo "\n--- 3. STOREFRONT CATALOG APIS ---\n";
$productController = app(\App\Http\Controllers\Api\V1\ProductController::class);

$listReq = Request::create('/api/v1/products', 'GET');
$listResp = $productController->index($listReq);
$listData = json_decode($listResp->getContent(), true);
assertTest("GET /api/v1/products returns paginated catalog", $listResp->getStatusCode() === 200 && !empty($listData['data']['data']));

$featuredResp = $productController->featured();
$featuredData = json_decode($featuredResp->getContent(), true);
assertTest("GET /api/v1/featured-products returns curated items", $featuredResp->getStatusCode() === 200 && count($featuredData['data']) > 0);

$firstProduct = Product::first();
$detailResp = $productController->show($firstProduct->slug);
$detailData = json_decode($detailResp->getContent(), true);
assertTest("GET /api/v1/products/{slug} returns complete product specs", $detailResp->getStatusCode() === 200 && ($detailData['data']['product']['id'] ?? null) === $firstProduct->id);

// 4. Test Cart Management APIs
echo "\n--- 4. SHOPPING CART OPERATIONS ---\n";
$cartController = app(\App\Http\Controllers\Api\V1\CartController::class);

$addCartReq = Request::create('/api/v1/cart/items', 'POST', [
    'product_id' => $firstProduct->id,
    'quantity' => 2,
]);
$addCartReq->headers->set('X-Session-Id', 'test_session_verification');
$addCartResp = $cartController->addItem($addCartReq);
$addCartData = json_decode($addCartResp->getContent(), true);
assertTest("POST /api/v1/cart/items successfully adds 2 units", $addCartResp->getStatusCode() === 200 && ($addCartData['data']['items_count'] ?? 0) >= 2);

$getCartReq = Request::create('/api/v1/cart', 'GET');
$getCartReq->headers->set('X-Session-Id', 'test_session_verification');
$getCartResp = $cartController->index($getCartReq);
$getCartData = json_decode($getCartResp->getContent(), true);
assertTest("GET /api/v1/cart returns updated subtotal and items", $getCartResp->getStatusCode() === 200 && ($getCartData['data']['subtotal'] ?? 0) > 0);

// 5. Test Coupon Validation
echo "\n--- 5. PROMOTIONAL COUPON ENGINE ---\n";
$couponController = app(\App\Http\Controllers\Api\V1\CouponController::class);
$couponReq = Request::create('/api/v1/coupons/validate', 'POST', [
    'code' => 'SAFECELL10',
    'subtotal' => 1500,
]);
$couponResp = $couponController->validateCoupon($couponReq);
$couponData = json_decode($couponResp->getContent(), true);
assertTest("POST /api/v1/coupons/validate verifies 10% discount", $couponResp->getStatusCode() === 200 && ($couponData['data']['discount_amount'] ?? 0) == 150);

// 6. Test Admin Dashboard & Controls
echo "\n--- 6. ADMINISTRATIVE SUITE ---\n";
$adminDashboardController = app(\App\Http\Controllers\Api\V1\Admin\AdminDashboardController::class);
$dashResp = $adminDashboardController->index();
$dashData = json_decode($dashResp->getContent(), true);
assertTest("GET /api/v1/admin/dashboard calculates revenues, counts & low stock", $dashResp->getStatusCode() === 200 && isset($dashData['data']['stats']['total_products']));

$adminOrderController = app(\App\Http\Controllers\Api\V1\Admin\AdminOrderController::class);
$ordersReq = Request::create('/api/v1/admin/orders', 'GET');
$ordersResp = $adminOrderController->index($ordersReq);
assertTest("GET /api/v1/admin/orders lists customer transactions", $ordersResp->getStatusCode() === 200);

// 7. Test Order Placement
echo "\n--- 7. ORDER CHECKOUT & FULFILLMENT ---\n";
$orderController = app(\App\Http\Controllers\Api\V1\OrderController::class);
$orderReq = Request::create('/api/v1/orders', 'POST', [
    'address' => [
        'name' => 'Kishan Customer',
        'phone' => '+91 9876543210',
        'email' => 'customer@safecell.com',
        'address_line_1' => '12 Rosewood Boulevard',
        'city' => 'Bengaluru',
        'state' => 'Karnataka',
        'postal_code' => '560001',
    ],
    'payment_method' => 'cod',
    'coupon_code' => 'SAFECELL10',
    'items' => [
        [
            'product_id' => $firstProduct->id,
            'quantity' => 1,
        ]
    ]
]);
$orderResp = $orderController->store($orderReq);
$orderData = json_decode($orderResp->getContent(), true);
$orderNum = $orderData['data']['order']['order_number'] ?? ($orderData['data']['order_number'] ?? null);
assertTest("POST /api/v1/orders places new order successfully", $orderResp->getStatusCode() === 201 && !empty($orderNum));

// 8. Test Admin Category & Brand CRUD
echo "\n--- 8. ADMIN CRUD OPERATIONS ---\n";
$adminCatController = app(\App\Http\Controllers\Api\V1\Admin\AdminCategoryController::class);
$newCatReq = Request::create('/api/v1/admin/categories', 'POST', [
    'name' => 'Eye Creams & Balms',
    'description' => 'Targeted rejuvenation for the delicate orbital eye area.',
    'status' => true,
]);
$newCatResp = $adminCatController->store($newCatReq);
$newCatData = json_decode($newCatResp->getContent(), true);
assertTest("POST /api/v1/admin/categories creates category", $newCatResp->getStatusCode() === 201 && !empty($newCatData['data']['id']));

$createdCatId = $newCatData['data']['id'] ?? 0;
if ($createdCatId) {
    $delCatResp = $adminCatController->destroy($createdCatId);
    assertTest("DELETE /api/v1/admin/categories/{id} deletes test category", $delCatResp->getStatusCode() === 200);
}

// 9. Test Inventory Adjustment
$adminInvController = app(\App\Http\Controllers\Api\V1\Admin\AdminInventoryController::class);
$firstInv = Inventory::first();
$adjustReq = Request::create("/api/v1/admin/inventory/{$firstInv->id}/stock", 'PUT', [
    'type' => 'stock_in',
    'quantity' => 25,
    'notes' => 'Batch restock test',
]);
$adjustResp = $adminInvController->updateStock($adjustReq, $firstInv->id);
assertTest("PUT /api/v1/admin/inventory/{id}/stock restocks warehouse", $adjustResp->getStatusCode() === 200);

echo "\n=======================================================\n";
echo "   TOTAL TESTS: " . ($passCount + $failCount) . " | PASSED: $passCount | FAILED: $failCount\n";
echo "=======================================================\n\n";

if ($failCount === 0) {
    echo ">>> ALL INTEGRATION TESTS PASSED WITH 100% SUCCESS <<<\n\n";
}
