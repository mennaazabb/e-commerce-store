<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Interfaces\PaymentGatewayInterface;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    protected $paymentGateway;
    public function __construct(PaymentGatewayInterface $paymentGateway)
    {
        $this->paymentGateway = $paymentGateway;
    }
    // هذه الميثود يتم استدعاؤها من رابط (URL) خارجي بواسطة Paymob بعد انتهاء الدفع
    public function callBack(Request $request)
    {
        // نطلب من "الخدمة" التحقق من البيانات المرسلة
        $success = $this->paymentGateway->callBack($request);

        // الرد النهائي الذي يظهر في المتصفح أو تطبيق الموبايل
        if ($success) {
            return response()->json(['status' => true, 'message' => 'Payment Successful']);
        }

        return response()->json(['status' => false, 'message' => 'Payment Failed'], 400);
    }
}
