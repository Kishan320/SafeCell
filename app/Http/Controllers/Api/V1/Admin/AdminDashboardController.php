<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\BaseApiController;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends BaseApiController
{
    public function index(): JsonResponse
    {
        $totalRevenue = (float) Order::where('order_status', '!=', 'cancelled')->sum('total_amount');
        $totalOrders = Order::count();
        $totalCustomers = User::where('role', 'customer')->count();
        $totalProducts = Product::count();
        $pendingOrders = Order::where('order_status', 'pending')->count();
        $lowStockProducts = Product::where('stock', '<=', 10)->count();

        // Recent 5 Orders
        $recentOrders = Order::with(['user:id,name,email', 'items'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Sales for last 7 days
        $salesLast7Days = Order::where('order_status', '!=', 'cancelled')
            ->where('created_at', '>=', now()->subDays(6)->startOfDay())
            ->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('SUM(total_amount) as total'),
                DB::raw('COUNT(*) as orders_count')
            )
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Top 5 selling products
        $topProducts = Product::where('status', true)
            ->orderBy('reviews_count', 'desc')
            ->limit(5)
            ->get(['id', 'name', 'slug', 'price', 'thumbnail', 'stock', 'rating']);

        return $this->successResponse([
            'stats' => [
                'total_revenue' => $totalRevenue,
                'formatted_total_revenue' => '₹' . number_format($totalRevenue, 2),
                'total_orders' => $totalOrders,
                'total_customers' => $totalCustomers,
                'total_products' => $totalProducts,
                'pending_orders' => $pendingOrders,
                'low_stock_products' => $lowStockProducts,
            ],
            'recent_orders' => $recentOrders,
            'sales_chart' => $salesLast7Days,
            'top_products' => $topProducts,
        ]);
    }
}
