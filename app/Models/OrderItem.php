<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Pivot;

class OrderItem extends Pivot
{
    protected $fillable = [
        'order_id',
        'product_id',
        'store_id',
        'product_name',
        'price',
        'quantity',
        'options'
    ];

    // تفكير المهندس: تحويل النص القادم من DB إلى JSON Object ليستخدمه مبرمج الموبايل بسهولة
    protected $casts = [
        'options' => 'json',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function store()
    {
        return $this->belongsTo(Store::class);
    }
}
