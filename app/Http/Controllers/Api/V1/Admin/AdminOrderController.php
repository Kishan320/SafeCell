<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\BaseApiController;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdminOrderController extends BaseApiController
{
    public function index(Request $request): JsonResponse
    {
        $query = Order::with(['user:id,name,email,phone', 'items', 'addresses']);

        if ($request->filled('status')) {
            $query->where('order_status', $request->status);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('order_number', 'like', "%{$s}%")
                  ->orWhereHas('user', function ($uq) use ($s) {
                      $uq->where('name', 'like', "%{$s}%")->orWhere('email', 'like', "%{$s}%");
                  });
            });
        }

        $orders = $query->orderBy('created_at', 'desc')->paginate(15);
        return $this->successResponse($orders);
    }

    public function show(int $id): JsonResponse
    {
        $order = Order::with(['user', 'items.product', 'addresses', 'statusHistories', 'payments'])->findOrFail($id);
        return $this->successResponse($order);
    }

    public function updateStatus(Request $request, int $id): JsonResponse
    {
        $order = Order::findOrFail($id);

        $request->validate([
            'order_status' => 'required|in:pending,processing,shipped,delivered,cancelled',
            'payment_status' => 'nullable|in:pending,paid,failed,refunded',
            'comment' => 'nullable|string',
        ]);

        $order->order_status = $request->order_status;
        if ($request->filled('payment_status')) {
            $order->payment_status = $request->payment_status;
        }
        $order->save();

        OrderStatusHistory::create([
            'order_id' => $order->id,
            'status' => $order->order_status,
            'comment' => $request->comment ?? 'Status updated by Admin',
            'created_by' => $request->user()->name,
        ]);

        return $this->successResponse($order->load(['statusHistories']), 'Order status updated successfully');
    }
}
