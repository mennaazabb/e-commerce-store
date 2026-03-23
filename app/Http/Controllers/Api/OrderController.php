<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {

        $user = auth('sanctum')->user();
        if (! $user) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized user'
            ]);
        }

        $orders = Order::where('user_id', auth('sanctum')->id())
            ->latest()
            ->paginate(10);

        return response()->json([
            'status' => true,
            'data' => $orders
        ]);
    }
    public function show(Request $request, $number)
    {
        $order = Order::where('number', '=', $number)->with(['products', 'addresses'])->firstOrFail();
        if ($order->user_id) {
            if (auth('sanctum')->id() !== $order->user_id) {
                return response()->json([
                    'status' => false,
                    'message' => 'Unauthorized user'
                ]);
            }
        } else {
            if ($request->query('token') !== $order->access_token)
                return response()->json([
                    'status' => false,
                    'message' => 'unauthorized token'
                ]);
        }

        return response()->json([
            'status' => true,
            'data' => $order
        ]);
    }
}
