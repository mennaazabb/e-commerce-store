<?php

use App\Interfaces\PaymentGatewayInterface;
use App\Models\Order;
use App\Services\BasePaymentService;
use Illuminate\Http\Request;
use Symfony\Component\Routing\Loader\Configurator\CollectionConfigurator;

class PaymobPaymentService extends BasePaymentService implements PaymentGatewayInterface
{
    protected $api_key;
    protected $integrations_id;
    public function __construct()
    {
        $this->base_url = config('services.paymob.base_url');
        $this->api_key = config('services.paymob.api_key');
        $this->header = [
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
        ];

        $this->integrations_id = [4865052, 4864845];
    }

    public function generateToken()
    {
        $response = $this->buildRequest('POST', '/api/auth/tokens', ['api_key' => $this->api_key]);
        return $response['data']['token'];
    }

    public function sendPayment(Request $request)
    {
        $this->header['Authorization'] = 'Bearer ' . $this->generateToken();

        $data = [
            'amount_cents' => $request->total_amount * 100,
            'currency' => 'EGP',
            'merchant_order_id' => $request->payment_batch_id,
            'api_source' => 'INVOICE',
            'intergrations' => $this->integrations_id,
        ];

        $response = $this->buildRequest('POST', '/api/ecommerce/orders', $data);

        if ($response['success']) {
            return [
                'success' => true,
                'url' => $response['data']['url']
            ];
        }

        return [
            'success' => false,
            'url' => route('payment.failed')
        ];
    }

    public function callBack(Request $request)
    {
        $response = $request->all();
        Storage::put('paymob_logs/' . now()->format('Y-m-d_H-i-s') . '.json', json_encode($response));

        // التحقق من مفتاح 'success' في رد Paymob
        if (isset($response['success']) && $response['success'] === 'true') {

            // جلب المعرف الموحد الذي أرسلناه في الخطوة 2
            $batchId = $response['merchant_order_id'] ?? null;

            if ($batchId) {
                // تحديث قاعدة البيانات: كل الطلبات "الإخوة" اللي ليهم نفس الـ batch_id يبقوا "Paid"
                Order::where('payment_batch_id', $batchId)->update([
                    'payment_status' => 'paid',
                    'status' => 'processing' // نغير الحالة من "انتظار" إلى "قيد التنفيذ"
                ]);
            }

            return true; // نجاح كامل
        }
        return false;  //فشل في الدفع (رصيد غير كافٍ مثلاً)
    }
}
