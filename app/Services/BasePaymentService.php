<?php

namespace App\Services;

use Exception;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class BasePaymentService
{
    protected $base_url;
    protected array $header = [];

    protected function buildRequest($method, $url, $data = null, $type = 'json')
    {
        try {
            $response = Http::withHeaders($this->header)->send(
                $method,
                $this->base_url . $url,
                [
                    $type => $data
                ]
            );

            if ($response->successful()) {
                return [
                    'success' => true,
                    'data' => $response->json(),
                    'status' => $response->status()
                ];
            }

            Log::error('Payment API Error: ' . $response->body()); // نسجل الخطأ في اللوج للمراجعة
            return [
                'success' => false,
                'data'    => $response->json(),
                'status'  => $response->status(),
            ];
        } catch (Exception $e) {
            log::critical('Payment Connection Exception: ' . $e->getMessage());
            return [
                'success' => false,
                'data' => 'Payment Connection Exception: ' . $e->getMessage(),
                'status' => 500
            ];
        }
    }
}
