<?php

namespace App\Services;

use App\Events\OrderCreated;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Exception;
use Str;

class OrderService
{
    /**
     * وظيفة هذه الخدمة هي تحويل السلة إلى طلب حقيقي
     */
    public function createOrder($request, $cartItems, $userId = null)
    {
        $itemsByStore = $cartItems->groupBy('product.store_id');
        $paymentBatchId = 'PAY' . now()->format('Ymd') . strtoupper(Str::random(6));

        // 1. تنفيذ حفظ البيانات في الداتابيز
        $orders = DB::transaction(function () use ($request, $itemsByStore, $userId, $paymentBatchId) {
            $createdOrders = [];
            foreach ($itemsByStore as $store_id => $cart_items) {
                $order = Order::create([
                    'store_id' => $store_id,
                    'user_id' => $userId,
                    'payment_batch_id' => $paymentBatchId,
                    'payment_method' => $request->post('payment_method', 'cash'),
                    'total' => $cart_items->sum('total'),
                    'status' => 'pending',
                    'payment_status' => 'pending',
                ]);

                foreach ($cart_items as $item) {
                    $product = $item->product()->lockForUpdate()->first();
                    if ($product->quantity < $item->quantity) {
                        throw new Exception("عذراً، الكمية غير متوفرة.");
                    }
                    $product->decrement('quantity', $item->quantity);

                    OrderItem::create([
                        'order_id' => $order->id,
                        'store_id' => $item->product->store_id,
                        'product_id' => $item->product_id,
                        'product_name' => $item->product->name,
                        'price' => $item->product->price,
                        'quantity' => $item->quantity,
                        'options' => $item->options,
                    ]);
                }

                foreach ($request->post('addr') as $type => $address) {
                    $address['type'] = $type;
                    $order->addresses()->create($address);
                }

                $createdOrders[] = $order;
            }
            return $createdOrders;
        });

        // 2. إطلاق الأحداث (خارج الـ Transaction) لضمان أن البيانات حُفظت فعلياً

        foreach ($orders as $order) {
            event(new OrderCreated($order));
        }

        return [
            'orders' => $orders,
            'payment_batch_id' => $paymentBatchId,
            'total_amount' => $cartItems->sum('total'),
        ];
    }
}
