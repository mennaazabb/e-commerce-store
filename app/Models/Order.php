<?php

namespace App\Models;

use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use App\Models\Store;
use Str;

class Order extends Model
{
    protected $fillable = [
        'store_id',
        'user_id',
        'number',
        'status',
        'payment_status',
        'payment_method',
        'shipping',
        'tax',
        'discount',
        'total'
    ];
    public static function booted()
    {
        static::creating(function ($order) {
            // توليد رقم: السنة والشهر واليوم + 6 حروف عشوائية فريدة
            $order->number = now()->format('Ymd') . strtoUpper(Str::random(6));

            $order->access_token = (string) Str::uuid();
        });


        static::addGlobalScope('vendor_orders', function (Builder $builder) {
            $user = Auth::user();
            if ($user && $user->isVendor() && $user->store_id) {
                $builder->where('store_id', '=', $user->store_id);
            }
        });
    }

    public function products()
    {
        return $this->belongsToMany(Product::class, 'order_items', 'order_id', 'product_id')
            ->using(OrderItem::class)
            ->withPivot('product_name', 'price', 'quantity', 'options');
    }

    public function addresses()
    {
        return $this->hasMany(OrderAddress::class);
    }

    // علاقة ذكية: تجلب فقط عنوان الشحن من بين كل العناوين
    public function shippingAddress()
    {
        return $this->hasOne(OrderAddress::class)->where('type', 'shipping');
    }

    public function user()
    {
        return $this->belongsTo(User::class)->withDefault([
            'name' => 'Guest Customer'
        ]);
    }

    public function store()
    {
        return $this->belongsTo(Store::class, 'store_id', 'id');
    }
}
