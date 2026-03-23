<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Interfaces\PaymentGatewayInterface;
use App\Repositories\Cart\CartRepository;
use App\Services\OrderService;
use Exception;
use Illuminate\Http\Request;
use Throwable;

class CheckoutController extends Controller
{
    protected $orderService;
    protected $paymentGateway;
    public function __construct(OrderService $orderService, PaymentGatewayInterface $paymentGateway)
    {
        $this->orderService = $orderService;
        $this->paymentGateway = $paymentGateway;
    }
    public function store(Request $request, CartRepository $cart)
    {
        $cartItems = $cart->get();
        if ($cartItems->isEmpty()) {
            return response()->json(['message' => 'سلة المشتريات فارغة'], 400);
        }
        try {
            $userId = auth('sanctum')->id() ?? $request->user()?->id;
            $result = $this->orderService->createOrder($request, $cartItems, $userId);
            $cart->empty();

            if ($request->post('payment_method') == 'card') {

                $paymentResponse = $this->paymentGateway->sendPayment(new Request([
                    'payment_batch_id' => $result['payment_batch_id'],
                    'total_amount' => $result['total'],
                ]));

                if ($paymentResponse['success']) {
                    return response()->json([
                        'status' => true,
                        'message' => 'تم إنشاء الطلبات، جاري التوجيه لصفحة الدفع',
                        'payment_url' => $paymentResponse['url'], // هذا الرابط يفتحه الفرونت إند
                        'batch_id' => $result['payment_batch_id']
                    ], 201);
                }
            }

            return response()->json([
                'status' => true,
                'message' => 'تم إنشاء الطلبات بنجاح (دفع عند الاستلام)',
                'data' => $result['orders']
            ], 201);
        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'فشلت العملية',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
