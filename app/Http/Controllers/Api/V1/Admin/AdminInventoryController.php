<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\BaseApiController;
use App\Models\Inventory;
use App\Models\InventoryTransaction;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdminInventoryController extends BaseApiController
{
    public function index(Request $request): JsonResponse
    {
        $query = Inventory::with(['product.brand', 'product.category', 'variant']);

        if ($request->filled('low_stock')) {
            $query->whereColumn('current_stock', '<=', 'low_stock_threshold');
        }

        $inventories = $query->orderBy('current_stock', 'asc')->paginate(20);
        return $this->successResponse($inventories);
    }

    public function updateStock(Request $request, int $id): JsonResponse
    {
        $inventory = Inventory::findOrFail($id);

        $request->validate([
            'quantity' => 'required|integer',
            'type' => 'required|in:stock_in,stock_out,adjustment',
            'notes' => 'nullable|string',
        ]);

        $change = (int) $request->quantity;
        if ($request->type === 'stock_out' && $change > 0) {
            $change = -$change;
        }

        $newStock = max(0, $inventory->current_stock + $change);
        $inventory->current_stock = $newStock;
        $inventory->save();

        // Also update product stock
        Product::where('id', $inventory->product_id)->update(['stock' => $newStock]);

        InventoryTransaction::create([
            'product_id' => $inventory->product_id,
            'variant_id' => $inventory->variant_id,
            'quantity' => $change,
            'type' => $request->type,
            'notes' => $request->notes ?? 'Manual inventory update by Admin',
        ]);

        return $this->successResponse($inventory->load(['product']), 'Inventory stock updated successfully');
    }
}
