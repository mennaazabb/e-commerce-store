<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class OrdersController extends Controller
{
    public function index()
    {
        // بفضل الـ Global Scope سيتم جلب طلبات المتجر فقط تلقائياً
        $orders = Order::with(['user', 'store'])
            ->latest()
            ->paginate(15);

        return view('dashboard.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        // التحقق من الصلاحية (Policy)
        //$this->authorize('view', $order);

        // جلب المنتجات من خلال الـ Pivot table والعناوين
        $order->load(['products', 'addresses', 'user']);

        return view('dashboard.orders.show', compact('order'));
    }

    public function update(Request $request, Order $order)
    {
        //$this->authorize('update', $order);

        $request->validate([
            'status' => 'required|in:pending,processing,shipped,delivered,cancelled',
        ]);

        $order->update([
            'status' => $request->status
        ]);

        return redirect()->route('dashboard.orders.show', $order->id)
            ->with('success', "Order status updated to {$request->status} successfully");
    }
}
