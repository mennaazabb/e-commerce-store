<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class VendorOrdersController extends Controller
{
    public function index()
    {

        $orders = Order::with(['products', 'addresses'])
            ->latest()
            ->paginate(10);

        return response()->json([
            'status' => true,
            'data' => $orders
        ]);
        //$vendor = auth('sanctum')->user();
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,processing,shipped,delivered,cancelled',
        ]);

        $order = Order::findOrFail($id);

        $this->authorize('update', $order);

        $order->update([
            'status' => $request->status
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Order status updated successfully',
            'data' => [
                'order_id' => $order->id,
                'new_status' => $order->status
            ]
        ]);
    }
}
